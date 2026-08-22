@props(['action'])

@if(config('services.recaptcha.site_key'))
    {{--
        Token disegarkan berkala, bukan diambil saat tombol kirim ditekan.
        Token reCAPTCHA v3 kedaluwarsa dalam 2 menit, sedangkan keempat formulir
        di situs ini punya cara submit yang berbeda-beda (POST biasa, handler
        anti-kirim-ganda, dan fetch). Menyegarkan tiap 90 detik membuat token
        selalu masih berlaku tanpa perlu menyisipkan diri ke handler mana pun.
    --}}
    <input type="hidden" name="recaptcha_token" data-recaptcha-action="{{ $action }}" value="">

    @once
        @push('styles')
        <style nonce="{{ Vite::cspNonce() }}">
        .recaptcha-gangguan {
            margin-top: 12px;
            padding: 12px 16px;
            background: #fff4e5;
            border-left: 4px solid #ed6c02;
            border-radius: 6px;
            color: #663c00;
            font-size: 14px;
            line-height: 1.6;
        }
        </style>
        @endpush

        @push('scripts')
        <script nonce="{{ Vite::cspNonce() }}" src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
        <script nonce="{{ Vite::cspNonce() }}">
        (function () {
            const siteKey = @json(config('services.recaptcha.site_key'));
            const kolom = document.querySelectorAll('input[data-recaptcha-action]');

            if (!kolom.length) {
                return;
            }

            /**
             * Tanpa token, server menolak kiriman. Kalau skrip Google gagal
             * dimuat - domain belum terdaftar di kunci reCAPTCHA, jaringan
             * memblokir Google, atau layanannya sedang bermasalah - pengunjung
             * hanya akan melihat pesan validasi yang membingungkan. Jadi
             * penyebabnya disampaikan langsung di formulir.
             */
            function tampilkanGangguan() {
                kolom.forEach(function (input) {
                    const induk = input.parentNode;

                    if (!induk || induk.querySelector('.recaptcha-gangguan')) {
                        return;
                    }

                    const catatan = document.createElement('p');
                    catatan.className = 'recaptcha-gangguan';
                    catatan.setAttribute('role', 'alert');
                    catatan.textContent = 'Verifikasi keamanan tidak dapat dimuat, sehingga formulir belum bisa dikirim. '
                        + 'Periksa koneksi internet Anda lalu muat ulang halaman. '
                        + 'Bila terus berulang, silakan hubungi petugas PPID.';

                    induk.insertBefore(catatan, input.nextSibling);
                });
            }

            function segarkanToken() {
                grecaptcha.ready(function () {
                    kolom.forEach(function (input) {
                        grecaptcha
                            .execute(siteKey, { action: input.dataset.recaptchaAction })
                            .then(function (token) { input.value = token; })
                            .catch(function () { tampilkanGangguan(); });
                    });
                });
            }

            if (typeof grecaptcha === 'undefined') {
                tampilkanGangguan();

                return;
            }

            segarkanToken();
            setInterval(segarkanToken, 90000);
        })();
        </script>
        @endpush
    @endonce
@endif
