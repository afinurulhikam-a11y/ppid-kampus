{{-- Isi bersama semua halaman error. $kode diisi oleh view pemanggil. --}}
<section class="error-page">
    <div class="error-box">
        <div class="error-code">{{ $kode }}</div>
        <h1 class="error-title">{{ __('messages.errors.'.$kode.'.title') }}</h1>
        <p class="error-message">{{ __('messages.errors.'.$kode.'.message') }}</p>

        <a href="{{ url(app()->getLocale()) }}" class="error-link">
            <i class="fas fa-arrow-left"></i> {{ __('messages.errors.back_home') }}
        </a>
    </div>
</section>

@push('styles')
<style nonce="{{ Vite::cspNonce() }}">
.error-page {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 60vh;
    padding: 60px 20px;
}
.error-box {
    max-width: 560px;
    text-align: center;
}
.error-code {
    font-size: 96px;
    font-weight: 800;
    line-height: 1;
    color: #03428B;
    opacity: .25;
}
.error-title {
    margin-top: 8px;
    font-size: 26px;
    color: #03428B;
}
.error-message {
    margin-top: 12px;
    color: #555;
    line-height: 1.7;
}
.error-link {
    display: inline-block;
    margin-top: 28px;
    padding: 12px 24px;
    background: #03428B;
    color: #fff;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
}
.error-link:hover { background: #022f63; }

@media (max-width: 600px) {
    .error-code { font-size: 64px; }
    .error-title { font-size: 20px; }
}
</style>
@endpush
