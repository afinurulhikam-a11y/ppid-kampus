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
        @push('scripts')
        <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
        <script>
        (function () {
            const siteKey = @json(config('services.recaptcha.site_key'));
            const kolom = document.querySelectorAll('input[data-recaptcha-action]');

            if (!kolom.length || typeof grecaptcha === 'undefined') {
                return;
            }

            function segarkanToken() {
                grecaptcha.ready(function () {
                    kolom.forEach(function (input) {
                        grecaptcha
                            .execute(siteKey, { action: input.dataset.recaptchaAction })
                            .then(function (token) { input.value = token; })
                            .catch(function () { /* biarkan kosong; server yang memutuskan */ });
                    });
                });
            }

            segarkanToken();
            setInterval(segarkanToken, 90000);
        })();
        </script>
        @endpush
    @endonce
@endif
