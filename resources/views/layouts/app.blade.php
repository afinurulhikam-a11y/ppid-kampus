@php
    $judulHalaman = trim($__env->yieldContent('title', 'PPID Politeknik Negeri Semarang'));
    $deskripsiHalaman = trim($__env->yieldContent('description', __('messages.site.description')));
    $gambarHalaman = trim($__env->yieldContent('og_image', asset('assets/logo-polines.png')));
    $localeAktif = app()->getLocale();
@endphp
<!DOCTYPE html>
<html lang="{{ $localeAktif }}" dir="{{ $localeAktif === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $judulHalaman }}</title>
    <meta name="description" content="{{ $deskripsiHalaman }}">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Beri tahu mesin pencari bahwa halaman ini punya versi bahasa lain. --}}
    @foreach(['id', 'en', 'zh', 'ar'] as $locale)
        <link rel="alternate" hreflang="{{ $locale }}" href="{{ preg_replace('#/'.$localeAktif.'(/|$)#', '/'.$locale.'$1', url()->current(), 1) }}">
    @endforeach

    {{-- Open Graph & Twitter: menentukan tampilan tautan saat dibagikan di
         WhatsApp dan media sosial, jalur penyebaran utama informasi publik. --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="PPID Politeknik Negeri Semarang">
    <meta property="og:locale" content="{{ $localeAktif }}">
    <meta property="og:title" content="{{ $judulHalaman }}">
    <meta property="og:description" content="{{ $deskripsiHalaman }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $gambarHalaman }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $judulHalaman }}">
    <meta name="twitter:description" content="{{ $deskripsiHalaman }}">
    <meta name="twitter:image" content="{{ $gambarHalaman }}">

    {{-- Lambang resmi Polines, dipotong dari logo di public/assets. --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" href="{{ asset('favicon-32.png') }}" sizes="32x32">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    @vite(['resources/css/layouts/app.css', 'resources/css/homepage.css', 'resources/css/partials/utilitas.css', 'resources/js/homepage.js'])
    @stack('styles')
</head>
<body>
    {{-- Menu situs ini panjang. Tanpa tautan lompat, pengguna keyboard dan
         pembaca layar harus menelusuri seluruh menu di setiap halaman sebelum
         sampai ke isinya. --}}
    <a href="#konten-utama" class="skip-link">Lompat ke konten utama</a>

    <div id="site-shell">
        @include('partials.header')
        <main id="konten-utama" tabindex="-1">@yield('content')</main>
        @include('partials.footer')
    </div>
    @include('components.accessibility')
    @stack('scripts')
</body>
</html>
