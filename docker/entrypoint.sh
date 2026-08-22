#!/bin/sh
#
# Dijalankan setiap kontainer mulai, setelah Railway menyuntikkan environment
# variable. Urutannya penting: siapkan penyimpanan, tunggu database, jalankan
# migration, baru simpan cache konfigurasi.
#
set -e

: "${PORT:=8080}"

if [ -z "${APP_KEY}" ]; then
    echo "APP_KEY belum diisi."
    echo "Buat sekali di komputer lokal dengan: php artisan key:generate --show"
    echo "lalu simpan hasilnya sebagai variable APP_KEY di Railway."
    exit 1
fi

echo "Menyiapkan Apache pada port ${PORT}..."
sed -i "s/\${PORT}/${PORT}/g" /etc/apache2/sites-available/000-default.conf
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf

# Volume Railway dipasang di storage/app/public dan awalnya dimiliki root,
# sedangkan Apache berjalan sebagai www-data.
echo "Menyiapkan folder penyimpanan..."
mkdir -p \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# ---------------------------------------------------------------------------
# Database
#
# Alamatnya bisa datang dari DB_URL (satu variabel berisi seluruh koneksi,
# cara yang dipakai Railway lewat ${{MySQL.MYSQL_URL}}) atau dari DB_HOST dan
# DB_PORT terpisah. Keduanya didukung, dan yang dipakai dicetak ke log.
#
# Tanpa ini, referensi variabel yang keliru membuat Laravel jatuh ke 127.0.0.1
# dan memunculkan "Connection refused" yang tidak menjelaskan apa-apa.
# ---------------------------------------------------------------------------
DB_ALAMAT=$(php -r '
    $url = getenv("DB_URL");
    if ($url) {
        $bagian = parse_url($url);
        echo ($bagian["host"] ?? "").":".($bagian["port"] ?? 3306);
    } else {
        echo (getenv("DB_HOST") ?: "").":".(getenv("DB_PORT") ?: 3306);
    }
')
DB_TUJUAN_HOST=${DB_ALAMAT%%:*}
DB_TUJUAN_PORT=${DB_ALAMAT##*:}

echo "Database: ${DB_TUJUAN_HOST:-(kosong)}:${DB_TUJUAN_PORT}"

if [ -z "${DB_TUJUAN_HOST}" ] || [ "${DB_TUJUAN_HOST}" = "127.0.0.1" ] || [ "${DB_TUJUAN_HOST}" = "localhost" ]; then
    echo ""
    echo "Alamat database menunjuk ke dalam kontainer ini sendiri, bukan ke"
    echo "service database - artinya variabelnya belum terisi."
    echo ""
    echo "Cara termudah: di tab Variables service aplikasi, isi satu variabel"
    echo "berikut dan hapus DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, serta"
    echo "DB_PASSWORD:"
    echo ""
    echo "    DB_URL=\${{MySQL.MYSQL_URL}}"
    echo ""
    echo "Nama di dalam kurung harus sama persis dengan nama service database"
    echo "di Railway, termasuk besar kecil hurufnya."
    exit 1
fi

# Jaringan privat Railway baru siap beberapa saat setelah kontainer jalan,
# sehingga percobaan pertama bisa gagal walau konfigurasinya sudah benar.
echo "Menunggu database siap..."
percobaan=0
until php -r 'exit(@fsockopen($argv[1], (int) $argv[2], $e, $s, 3) ? 0 : 1);' "$DB_TUJUAN_HOST" "$DB_TUJUAN_PORT" 2>/dev/null; do
    percobaan=$((percobaan + 1))
    if [ "$percobaan" -ge 20 ]; then
        echo ""
        echo "Database tidak menjawab setelah 60 detik."
        echo "Periksa service database di Railway sudah berjalan, dan nama"
        echo "service pada referensi variabel sudah sesuai."
        exit 1
    fi
    sleep 3
done
echo "Database siap."

echo "Menjalankan migration..."
php artisan migrate --force

# Dijalankan ulang tiap start karena volume menimpa symlink dari image.
echo "Menautkan folder unggahan..."
php artisan storage:link --force

echo "Menyimpan cache konfigurasi..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Memeriksa reCAPTCHA..."
php artisan ppid:cek-recaptcha || echo "(peringatan di atas tidak menghentikan deploy)"

# ---------------------------------------------------------------------------
# MPM Apache
#
# mod_php mensyaratkan MPM prefork, dan Apache menolak jalan bila lebih dari
# satu MPM aktif. a2dismod saat build ternyata tidak cukup, karena berkas
# pengaktifnya bisa berasal dari tempat yang tidak dikelola a2enmod. Di sini
# berkasnya dihapus langsung.
# ---------------------------------------------------------------------------
rm -f /etc/apache2/mods-enabled/mpm_event.conf       /etc/apache2/mods-enabled/mpm_event.load       /etc/apache2/mods-enabled/mpm_worker.conf       /etc/apache2/mods-enabled/mpm_worker.load

if [ ! -e /etc/apache2/mods-enabled/mpm_prefork.load ]; then
    a2enmod mpm_prefork >/dev/null 2>&1 || true
fi

if ! apache2ctl configtest >/dev/null 2>&1; then
    echo ""
    echo "Konfigurasi Apache ditolak. Rinciannya:"
    apache2ctl configtest 2>&1 || true
    echo ""
    echo "Modul MPM di mods-enabled:"
    ls /etc/apache2/mods-enabled/ | grep -i mpm || echo "  (tidak ada)"
    echo ""
    echo "Baris LoadModule mpm di seluruh /etc/apache2:"
    grep -rn "LoadModule mpm" /etc/apache2/ 2>/dev/null || echo "  (tidak ada)"
    exit 1
fi

echo "Siap. Menjalankan Apache."
exec apache2-foreground
