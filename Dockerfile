# syntax=docker/dockerfile:1

# ---------------------------------------------------------------------------
# Tahap 1: bangun aset frontend
#
# Node hanya diperlukan saat membangun. Hasilnya berupa public/build yang
# disalin ke image akhir, sehingga Node tidak ikut terbawa ke server.
# ---------------------------------------------------------------------------
FROM node:22-alpine AS aset

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY vite.config.js postcss.config.js tailwind.config.js ./
COPY resources ./resources
COPY public ./public

RUN npm run build


# ---------------------------------------------------------------------------
# Tahap 2: image aplikasi
# ---------------------------------------------------------------------------
FROM php:8.3-apache

# Paket -dev sengaja tidak dibuang setelah kompilasi. Membuang libicu-dev dan
# libzip-dev ikut menghapus pustaka runtime-nya (libicu76, libzip5), sehingga
# ekstensi intl dan zip gagal dimuat saat dijalankan:
#   Unable to load dynamic library ... cannot open shared object file
# Selisih ukuran image jauh lebih kecil dibanding risiko kegagalan itu.
#
# Ekstensi yang diminta Laravel, Filament, dan paketnya. intl dan zip butuh
# pustaka sistem, jadi paket -dev-nya dipasang lebih dulu.
RUN apt-get update && apt-get install -y --no-install-recommends \
        libicu-dev \
        libzip-dev \
        libxml2-dev \
        unzip \
    && docker-php-ext-configure intl \
    && docker-php-ext-install -j"$(nproc)" \
        intl \
        zip \
        pdo_mysql \
        bcmath \
        opcache \
    && rm -rf /var/lib/apt/lists/*

# Pengaturan PHP untuk produksi
RUN { \
        echo 'opcache.enable=1'; \
        echo 'opcache.memory_consumption=128'; \
        echo 'opcache.max_accelerated_files=10000'; \
        echo 'opcache.validate_timestamps=0'; \
        echo 'expose_php=Off'; \
        echo 'upload_max_filesize=8M'; \
        echo 'post_max_size=10M'; \
        echo 'memory_limit=256M'; \
    } > /usr/local/etc/php/conf.d/ppid.ini

# Image php:*-apache memakai mod_php yang mensyaratkan MPM prefork.
# Pemasangan paket lewat apt di atas ikut mengaktifkan mpm_event, dan Apache
# menolak jalan bila dua MPM aktif bersamaan:
#   AH00534: apache2: Configuration error: More than one MPM loaded.
# a2dismod mengembalikan status bukan-nol bila modulnya memang belum aktif,
# jadi kegagalannya diabaikan.
RUN a2dismod mpm_event mpm_worker 2>/dev/null || true; \
    a2enmod mpm_prefork rewrite headers

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Dependensi PHP dipasang lebih dulu agar lapisan ini ikut cache selama
# composer.json dan composer.lock tidak berubah.
COPY composer.json composer.lock ./
RUN composer install \
        --no-dev \
        --no-interaction \
        --no-progress \
        --prefer-dist \
        --no-scripts \
        --optimize-autoloader

COPY . .
COPY --from=aset /app/public/build ./public/build

# composer install di atas memakai --no-scripts karena kode aplikasi belum
# tersalin. Sekarang lengkap, jadi autoload dibuat ulang dan skrip
# post-autoload-dump (package:discover dan filament:upgrade) ikut berjalan.
#
# APP_KEY sementara hanya hidup selama perintah ini. Perintah artisan menolak
# berjalan tanpanya, sementara kunci sebenarnya baru disuntikkan Railway saat
# kontainer start. Sengaja bukan ENV, agar tidak terbawa ke runtime dan tidak
# lolos dari pemeriksaan APP_KEY di entrypoint.
RUN APP_KEY="base64:$(head -c 32 /dev/urandom | base64)" \
    composer dump-autoload --optimize --no-dev

COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint
RUN chmod +x /usr/local/bin/entrypoint \
    && chown -R www-data:www-data storage bootstrap/cache

ENTRYPOINT ["entrypoint"]
