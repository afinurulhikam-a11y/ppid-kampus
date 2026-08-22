@extends('layouts.app')

@section('title', 'Struktur Organisasi - PPID Polines')

@section('content')

<section class="features">
    <div class="features-container">
        <h2 class="section-title">Struktur Organisasi PPID</h2>
        <p class="section-subtitle">Struktur Organisasi Pejabat Pengelola Informasi dan Dokumentasi (PPID) Politeknik Negeri Semarang</p>
        
        <div class="content-section">
            <div class="org-structure-wrapper">
                <img src="{{ asset('assets/struktur-org-ppid.jpg') }}" alt="Struktur Organisasi PPID Polines" class="org-structure-img">
            </div>
        </div>

    </div>
</section>
@endsection

