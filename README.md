# PPID Politeknik Negeri Semarang

Website Pejabat Pengelola Informasi dan Dokumentasi (PPID) Polines. Laravel 12 + Filament 5,
frontend Vite + Tailwind, database MySQL.

## Fitur

- Halaman informasi publik dalam 4 bahasa (`id`, `en`, `zh`, `ar`) di bawah prefix locale, misal `/id/profil/kontak`
- Formulir permintaan informasi dan pernyataan keberatan, masing-masing memberi nomor registrasi
  (`REQ-YYYYMM-000001` dan `OBJ-YYYYMM-000001`)
- Halaman `/id/tracking` untuk memantau status permohonan dengan nomor registrasi + email
- Survey kepuasan layanan dan manajemen berita
- Panel admin Filament di `/admin` untuk membalas permohonan dan mengelola konten

## Menjalankan di mesin baru

```bash
composer setup
```

Perintah itu menjalankan `composer install`, menyalin `.env.example` ke `.env`, membuat app key,
menjalankan migration, membuat symlink storage, lalu `npm install` dan `npm run build`.

Sebelum menjalankannya, buat database kosong bernama `ppid_kampus` (atau sesuaikan `DB_DATABASE`
di `.env`). Setelah selesai, buat akun admin panel:

```bash
php artisan make:filament-user
```

Untuk pengembangan sehari-hari:

```bash
composer dev     # server + queue + log + vite sekaligus
php artisan test # menjalankan seluruh test
```

Sebelum deploy, jalankan test **tanpa server Vite berjalan** (hentikan `composer dev` dan pastikan
`public/hot` tidak ada). Selama file itu ada, seluruh aset dilayani server Vite dev yang menerima
path apa pun, sehingga rujukan aset yang hilang dari hasil build tidak akan ketahuan sampai situs
sudah live.

## Deploy ke server publik

```bash
composer deploy
```

Script itu menghapus `public/hot`, memasang dependensi tanpa paket pengembangan, menjalankan
migration, membuat symlink storage, membangun aset, lalu menyimpan cache konfigurasi dan route.

### Deploy ke Railway

Project ini menyertakan `Dockerfile` dan `railway.json`, jadi Railway langsung
membangunnya tanpa konfigurasi tambahan. Seluruh situs — halaman publik dan
panel admin — dilayani satu service; tidak ada frontend terpisah yang perlu
di-hosting di tempat lain.

**1. Buat project dan database**

Di Railway: *New Project* → *Deploy from GitHub repo* → pilih repo ini. Lalu
tambahkan database dengan *New* → *Database* → *MySQL*.

**2. Siapkan APP_KEY**

```bash
php artisan key:generate --show
```

Salin hasilnya untuk dipakai di langkah berikutnya.

**Bila nanti berencana memindahkan isi database lokal ke Railway, pakai
`APP_KEY` yang sama persis dengan `.env` lokal.** NIK pemohon disimpan
terenkripsi dengan kunci itu; kunci yang berbeda membuat NIK pada data lama
tidak bisa dibaca lagi, dan tidak ada cara memulihkannya. Bila memulai dengan
database kosong, kunci baru tidak masalah.

**3. Isi environment variables**

Buka service aplikasi → tab *Variables*. Nilai `${{MySQL.*}}` merujuk otomatis
ke database yang tadi dibuat, jadi salin apa adanya:

```
APP_NAME=PPID Polines
APP_ENV=production
APP_DEBUG=false
APP_KEY=            # isi hasil: php artisan key:generate --show
APP_URL=            # isi domain Railway setelah langkah 4
APP_LOCALE=id
APP_FALLBACK_LOCALE=id

DB_CONNECTION=mysql
DB_URL=${{MySQL.MYSQL_URL}}

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=sync

LOG_CHANNEL=stack
LOG_STACK=daily
LOG_LEVEL=warning

RECAPTCHA_SITE_KEY=
RECAPTCHA_SECRET=
RECAPTCHA_MIN_SCORE=0.5

PPID_EMAIL=
MAIL_MAILER=log
MAIL_FROM_ADDRESS=ppid@polines.ac.id
MAIL_FROM_NAME=PPID Polines
```

`MAIL_MAILER=log` dipakai selama pengembangan: email tidak dikirim ke mana
pun, hanya dicatat ke log. Permohonan tetap tersimpan dan pemohon tetap
menerima nomor registrasinya di layar, jadi seluruh alur bisa diuji tanpa
SMTP. Isi email hanya muncul di log bila `LOG_LEVEL=debug`.

Bila nanti sudah ada SMTP, ganti menjadi:

```
MAIL_MAILER=smtp
MAIL_HOST=
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
```

`DB_URL` berisi seluruh koneksi dalam satu variabel, jadi tidak perlu mengisi
`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` satu per
satu. Nama di dalam kurung — `MySQL` pada contoh di atas — harus sama persis
dengan nama service database di Railway, termasuk besar kecil hurufnya. Bila
tidak cocok, nilainya kosong dan aplikasi mencoba menghubungi dirinya sendiri.

Cara paling aman: jangan mengetik manual. Di kolom nilai, ketik `${{` dan
Railway akan menawarkan daftar variabel dari service lain untuk dipilih.

`SESSION_DRIVER=database` dipilih, bukan `file`: sesi yang disimpan sebagai
berkas ikut hilang setiap kontainer dibuat ulang, dan admin akan terlempar
keluar dari panel. Tabelnya sudah dibuat oleh migration bawaan.

**4. Pasang volume untuk gambar berita**

Gambar yang diunggah lewat panel admin disimpan ke disk, bukan ke database.
Tanpa volume, gambar hilang setiap kali deploy ulang.

Di service aplikasi: *New* → *Volume*, lalu pasang di

```
/var/www/html/storage/app/public
```

**5. Ambil domain**

*Settings* → *Networking* → *Generate Domain*. Railway memberi alamat
`*.up.railway.app` lengkap dengan HTTPS. Isikan alamat itu ke `APP_URL`,
lalu tambahkan juga ke daftar domain di
<https://www.google.com/recaptcha/admin> agar formulir bisa dikirim.

**6. Buat akun admin**

Setelah deploy pertama berhasil, jalankan lewat Railway CLI:

```bash
railway run php artisan make:filament-user
railway run php artisan ppid:set-role email@polines.ac.id admin
```

Akun berikutnya bisa dibuat dari panel, di menu *Akun Petugas*.

**7. Periksa**

```bash
railway run php artisan ppid:cek-recaptcha
```

Lalu buka `/id` dan `/admin` di peramban, kirim satu permohonan uji, dan
pastikan emailnya sampai.

#### Yang dikerjakan otomatis setiap deploy

`docker/entrypoint.sh` menjalankan migration, membuat ulang symlink
`public/storage` (volume menimpa symlink dari image), menyimpan cache
konfigurasi, lalu memeriksa reCAPTCHA. Log pemeriksaan itu muncul di tab
*Deploy Logs* — tempat pertama yang dilihat kalau formulir bermasalah.

#### Kalau deploy gagal

Buka tab *Deploy Logs*. Entrypoint mencetak alamat database yang benar-benar
dipakai sebelum mencoba menyambung, jadi penyebabnya biasanya langsung terbaca.

| Yang terlihat di log | Artinya |
| --- | --- |
| `Alamat database menunjuk ke dalam kontainer ini sendiri` | `DB_URL` kosong atau nama service pada referensinya tidak cocok |
| `Database tidak menjawab setelah 60 detik` | Service database belum berjalan, atau kredensialnya salah |
| `APP_KEY belum diisi` | Variabel `APP_KEY` belum ditambahkan |
| `More than one MPM loaded` | Dua MPM Apache aktif bersamaan; Dockerfile memastikan hanya `mpm_prefork` |
| `Healthcheck failed` tanpa pesan lain | Lihat log tepat di atasnya; kontainer berhenti sebelum Apache sempat jalan |

#### Catatan

- **Email butuh SMTP dari luar.** Railway tidak menyediakannya. Brevo punya
  kuota gratis 300 email/hari, cukup untuk PPID. Dengan `MAIL_MAILER=log`,
  permohonan tetap tersimpan dan tetap terlihat di panel admin — hanya
  emailnya yang tidak terkirim.
- **Data lama tidak ikut pindah.** Migration hanya membuat struktur tabel.
  Untuk memindahkan isi database lokal, ekspor dengan `mysqldump` lalu impor
  ke MySQL Railway. Gambar berita lama disalin manual ke volume.
- **`QUEUE_CONNECTION=sync`** membuat email terkirim saat formulir dikirim,
  tanpa perlu service tambahan. Bila pengiriman terasa lambat, ubah ke
  `database` dan tambahkan satu service lagi dari repo yang sama dengan
  start command `php artisan queue:work`.

### Konfigurasi web server (bila tidak memakai Railway)

Bagian ini hanya diperlukan bila situs dipasang di server sendiri. Dengan
Railway, `Dockerfile` sudah mengurus semuanya.

Document root **harus** menunjuk ke folder `public/`, bukan ke akar project. Kalau tidak, seluruh
isi `.env`, kode, dan `vendor/` bisa diunduh siapa saja lewat browser.

**Apache** — sudah tersedia `public/.htaccess`; pastikan `mod_rewrite` aktif dan `AllowOverride All`
untuk direktori tersebut.

```apache
<VirtualHost *:443>
    ServerName ppid.polines.ac.id
    DocumentRoot /var/www/ppid-kampus/public

    <Directory /var/www/ppid-kampus/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

**Nginx**

```nginx
server {
    listen 443 ssl;
    server_name ppid.polines.ac.id;
    root /var/www/ppid-kampus/public;
    index index.php;

    client_max_body_size 8M;   # unggahan gambar berita

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* { deny all; }
}
```

### Hak akses folder

Hanya dua folder yang perlu bisa ditulis oleh proses web server:

```bash
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

### Checklist sebelum go-live

| Periksa | Kenapa penting |
| --- | --- |
| `public/hot` tidak ada | Kalau ada, `@vite()` menunjuk server Vite dev dan **seluruh CSS/JS mati** |
| `APP_DEBUG=false` | `true` membocorkan stack trace, path server, query SQL, dan potongan `.env` |
| `APP_ENV=production` | Mengaktifkan pemaksaan HTTPS pada semua tautan dan redirect |
| `APP_URL` domain asli | Dipakai untuk canonical, sitemap, dan tautan di dalam email |
| `APP_KEY` terisi | Tanpa ini sesi dan data terenkripsi tidak bisa dibaca |
| Document root ke `public/` | Mencegah `.env` dan kode sumber diunduh publik |
| `SESSION_SECURE_COOKIE=true` | Cookie sesi admin tidak terkirim lewat koneksi polos |
| `LOG_STACK=daily`, `LOG_LEVEL=warning` | Mencegah log memenuhi disk, tapi penolakan reCAPTCHA tetap tercatat |
| `RECAPTCHA_SITE_KEY` & `RECAPTCHA_SECRET` | Penyaring bot pada formulir publik |
| `PPID_EMAIL` terisi | Petugas menerima pemberitahuan permohonan baru |
| `MAIL_MAILER=smtp` + `MAIL_FROM_ADDRESS` domain instansi | Alamat `example.com` ditolak atau masuk spam |
| Akun admin dibuat | `php artisan make:filament-user` lalu `ppid:set-role ... admin` |
| `APP_KEY` dicadangkan | NIK terenkripsi dengannya; hilang berarti data tidak terbaca |
| Domain terdaftar di reCAPTCHA | Tanpa itu skrip Google ditolak dan formulir tidak bisa dikirim |
| Buka `/admin` dan `/id` | Memastikan panel dan situs publik sama-sama hidup |

Setelah `.env` diubah di server, jalankan `php artisan optimize` agar cache konfigurasi ikut
diperbarui. Melewatkan langkah ini membuat perubahan `.env` tidak berpengaruh sama sekali.

### Proteksi bot

Formulir publik disaring Google reCAPTCHA v3. Daftarkan domain di
<https://www.google.com/recaptcha/admin>, lalu isi `RECAPTCHA_SITE_KEY` dan `RECAPTCHA_SECRET`.

Selama `RECAPTCHA_SECRET` kosong, pemeriksaan dilewati dan formulir tetap bisa dipakai — berguna saat
pengembangan. Batas laju kiriman (5 per menit per IP untuk formulir, 15 untuk tracking) selalu aktif
apa pun keadaannya, sehingga tetap ada perlindungan meski reCAPTCHA belum dipasang atau server Google
sedang tidak bisa dijangkau.

Bila ada pemohon asli yang tertolak, turunkan `RECAPTCHA_MIN_SCORE`. Bila spam masih lolos, naikkan.
Penolakan dicatat di log dengan skornya, jadi angka yang tepat bisa dilihat dari sana.

### Akun dan peran

Buat akun pertama dengan `php artisan make:filament-user`, lalu naikkan ke admin:

```bash
php artisan ppid:set-role email@polines.ac.id admin
```

Setelah ada satu admin, akun berikutnya dikelola dari panel: **Akun Petugas** di
menu samping. Halaman itu hanya terlihat oleh admin.

Akun baru selalu berperan **petugas**. Perbedaannya:

| | Admin | Petugas |
| --- | --- | --- |
| Membaca permohonan, keberatan, survey | ya | ya |
| Membalas permohonan dan keberatan | ya | ya |
| Menghapus data apa pun | ya | tidak |
| Mengelola berita | ya | tidak |

Penghapusan dibatasi karena permohonan warga adalah catatan resmi, dan jawaban
survey yang hilang membiaskan statistik layanan.

### Pengiriman email di latar belakang

Bawaannya `QUEUE_CONNECTION=sync`: email dikirim saat formulir disubmit, aman
tanpa persiapan apa pun, tetapi pemohon menunggu sampai SMTP merespons. Untuk
membuat pengiriman berjalan di latar belakang, ubah ke `database` **dan**
jalankan worker sebagai service:

```ini
# /etc/systemd/system/ppid-queue.service
[Unit]
Description=Antrean PPID Polines
After=network.target

[Service]
User=www-data
Restart=always
ExecStart=/usr/bin/php /var/www/ppid-kampus/artisan queue:work --sleep=3 --tries=3 --max-time=3600

[Install]
WantedBy=multi-user.target
```

Tanpa worker yang berjalan, `database` membuat email menumpuk di tabel `jobs`
dan tidak pernah terkirim.

### Mencadangkan data

Dua hal yang perlu dicadangkan rutin, dan **ketiganya harus disimpan bersama**:

```bash
# 1. Basis data
mysqldump -u root -p ppid_kampus | gzip > ppid-$(date +%F).sql.gz

# 2. Berkas unggahan (gambar berita)
tar czf storage-$(date +%F).tar.gz storage/app/public

# 3. APP_KEY dari .env  <- tanpa ini, NIK pada cadangan tidak bisa dibuka lagi
grep APP_KEY .env
```

NIK pemohon disimpan dalam keadaan terenkripsi memakai `APP_KEY`. Mengganti
atau kehilangan `APP_KEY` membuat seluruh NIK yang tersimpan tidak dapat dibaca
kembali, dan tidak ada cara memulihkannya.

Jadwalkan lewat cron, misalnya tiap malam pukul 02.00:

```cron
0 2 * * * cd /var/www/ppid-kampus && mysqldump -u root -pRAHASIA ppid_kampus | gzip > /var/backups/ppid-$(date +\%F).sql.gz
```

## Yang harus ikut dipindahkan secara manual

Dua hal ini tidak ikut di repository dan harus disalin sendiri saat project dipindah:

1. **Isi database.** Ekspor dari mesin lama (`mysqldump ppid_kampus > ppid_kampus.sql`) lalu impor
   di mesin baru. Migration hanya membuat struktur tabel, bukan datanya.
2. **Folder `storage/app/public/`.** Berisi gambar berita yang diunggah lewat panel admin. Folder ini
   sengaja tidak ikut git, sedangkan kolom `news.image` di database menunjuk ke sana - kalau tidak
   disalin, gambar berita akan rusak.

`.env` juga tidak ikut git. Isi ulang dari `.env.example`, terutama `DB_PASSWORD`, `PPID_EMAIL`, dan
konfigurasi `MAIL_*` bila email ingin benar-benar terkirim (default `MAIL_MAILER=log` hanya mencatat
ke `storage/logs/laravel.log`).

## Email yang dikirim sistem

| Kapan | Ke siapa | Isi |
| --- | --- | --- |
| Permohonan informasi masuk | Pemohon | Konfirmasi berikut nomor registrasi dan tautan tracking |
| Permohonan informasi masuk | `PPID_EMAIL` | Pemberitahuan permohonan baru + tautan panel admin |
| Pernyataan keberatan masuk | `PPID_EMAIL` | Pemberitahuan keberatan baru + tautan panel admin |

`PPID_EMAIL` diatur lewat `config/ppid.php`. Kalau dikosongkan, pemberitahuan ke petugas dilewati -
permohonan tetap tersimpan dan tetap terlihat di panel admin. Kegagalan pengiriman email tidak pernah
membatalkan permohonan; penyebabnya dicatat di `storage/logs/laravel.log`.

### Menulis gaya tampilan

Content-Security-Policy situs ini tidak mengizinkan `unsafe-inline`, sehingga
atribut `style="..."` pada view **akan diabaikan peramban tanpa pesan apa pun**.
Tambahkan kelas di [resources/css/partials/utilitas.css](resources/css/partials/utilitas.css)
lalu pakai kelasnya. Setiap blok `<style>` dan `<script>` juga wajib membawa
`nonce="{{ Vite::cspNonce() }}"`.

Dua hal ini dijaga otomatis oleh test, jadi kelalaiannya ketahuan sebelum
sampai ke server. Template email di `resources/views/emails/` dikecualikan:
klien email membuang blok `<style>`, sehingga di sana inline style justru
diperlukan.

## Struktur singkat

| Lokasi | Isi |
| --- | --- |
| `routes/web.php` | Seluruh route publik, dikelompokkan per locale |
| `app/Http/Controllers/` | Formulir, tracking, berita, survey |
| `app/Models/Concerns/GeneratesNomorRegistrasi.php` | Penomoran registrasi anti-tabrakan |
| `app/Filament/Resources/` | Panel admin |
| `app/Mail/` | Template email konfirmasi dan pemberitahuan |
| `resources/views/` | Halaman Blade, dikelompokkan per menu |
| `resources/css/partials/` | CSS header, footer, dan panel aksesibilitas |
| `lang/` | Terjemahan 4 bahasa, jumlah kunci harus selalu sama |
| `app/Rules/Recaptcha.php` | Verifikasi reCAPTCHA; nonaktif bila kunci kosong |
| `app/Http/Middleware/SecurityHeaders.php` | Header keamanan halaman publik |
| `resources/views/errors/` | Halaman 404/419/429/500/503 bergaya situs |
| `config/ppid.php` | Email petugas penerima pemberitahuan |
| `Dockerfile`, `docker/` | Image dan skrip start untuk Railway |
| `app/Policies/` | Pembagian wewenang admin dan petugas |
| `lang/id/validation.php` | Pesan validasi berbahasa Indonesia |
| `resources/css/partials/utilitas.css` | Kelas pengganti atribut `style="..."` |
| `app/Filament/Resources/Users/` | Pengelolaan akun petugas |
