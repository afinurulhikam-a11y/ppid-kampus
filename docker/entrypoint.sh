#!/bin/sh
#
# Dijalankan setiap kontainer mulai, setelah Railway menyuntikkan environment
# variable. Urutannya penting: siapkan penyimpanan, jalankan migration, baru
# simpan cache konfigurasi.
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

echo "Siap. Menjalankan Apache."
exec apache2-foreground
