@extends('layouts.app')

@section('title', 'Visi & Misi - PPID Polines')

@section('content')

<section class="features">
    <div class="features-container">
        <h1 class="section-title">Visi & Misi</h1>
        
        {{-- Visi PPID --}}
        <div class="content-section">
            <h2 class="content-subtitle">Visi PPID</h2>
            <div class="content-box">
                <p>Menjadikan PPID Polines sebagai pendukung Politeknik Negeri Semarang dalam menuju Perguruan tinggi Vokasi yang Diakui, Mampu Bersaing, Akuntabel, Berkarakter dan Beretika dalam Penerapan Ilmu Pengetahuan, Teknologi, dan Bisnis melalui pelayanan prima di bidang pelayanan dan penyediaan informasi publik.</p>
            </div>
        </div>

        {{-- Misi PPID --}}
        <div class="content-section">
            <h2 class="content-subtitle">Misi PPID Polines</h2>
            <div class="content-list">
                <div class="list-item">
                    <span class="item-number">1</span>
                    <div class="item-content">
                        <p>Meningkatkan Kualitas Layanan Informasi Publik yang Profesional, Transparan, dan Akuntabel di Politeknik Negeri Semarang.</p>
                    </div>
                </div>

                <div class="list-item">
                    <span class="item-number">2</span>
                    <div class="item-content">
                        <p>Meningkatkan Pengelolaan Layanan Informasi Publik di Politeknik Negeri Semarang.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tugas dan Fungsi --}}
        <div class="content-section">
            <h2 class="content-subtitle">Tugas dan Fungsi PPID Polines</h2>
            <div class="content-box">
                <p>PPID Politeknik Negeri Semarang memiliki tugas untuk menyimpan dan mengelola informasi publik yang berkaitan dengan penyelenggaraan Politeknik Negeri Semarang sebagai Badan Publik.</p>
                
                <p style="margin-top: 20px;">Dalam melaksanakan tugasnya, PPID Polines menggunakan maklumat pelayanan sebagai berikut:</p>
                
                <p style="margin-top: 20px; font-style: italic;">menyelenggarakan layanan informasi publik kepada masyarakat terkait Politeknik Negeri Semarang sesuai amanat Undang-Undang No. 14 tahun 2008 tentang Keterbukaan Informasi Publik.</p>
            </div>
        </div>

    </div>
</section>
@endsection

