@php
    // Middleware SetLocale tidak berjalan untuk URL yang tidak cocok route mana
    // pun, sehingga bahasa harus dibaca ulang dari alamatnya di sini. Tanpa ini
    // pengunjung berbahasa Inggris tetap mendapat halaman error berbahasa
    // Indonesia.
    $segmen = request()->segment(1);
    app()->setLocale(in_array($segmen, ['id', 'en', 'zh', 'ar'], true) ? $segmen : config('app.locale'));
@endphp
@extends('layouts.app')

@section('title', __('messages.errors.503.title') . ' - PPID Politeknik Negeri Semarang')

@section('content')
    @include('errors._konten', ['kode' => '503'])
@endsection
