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

### Konfigurasi web server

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
| Akun admin dibuat | `php artisan make:filament-user` |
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
