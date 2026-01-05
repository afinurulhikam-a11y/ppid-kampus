@extends('layouts.app')

@section('title', 'PPID Polines')

@section('content')
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Layanan Informasi dan Dokumentasi</h1>
        <p>Terima kasih telah mengunjungi layanan PPID Politeknik Negeri Semarang. Layanan ini merupakan sarana layanan online bagi pemohon informasi publik sebagai salah satu wujud pelaksanaan keterbukaan informasi publik di Politeknik Negeri Semarang. Kami berkomitmen untuk menyediakan informasi publik yang transparan dan akuntabel sesuai dengan Undang-Undang Keterbukaan Informasi Publik.</p>
        <a href="#informasi" class="cta-button">
            AKSES INFORMASI <span class="arrow">→</span>
        </a>
    </div>
</section>

<!-- Features Section -->
    <section class="features">
        <div class="features-container">
            <h2 class="section-title">Layanan Kami</h2>
            <p class="section-subtitle">Pejabat Pengelola Informasi dan Dokumentasi (PPID) menyediakan layanan informasi publik yang mudah diakses dan transparan</p>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">📋</div>
                    <h3>Informasi Berkala</h3>
                    <p>Akses informasi yang wajib disediakan dan diumumkan secara berkala sesuai ketentuan peraturan perundang-undangan.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Informasi Serta Merta</h3>
                    <p>Informasi yang dapat mengancam hajat hidup orang banyak dan ketertiban umum yang wajib diumumkan secara serta merta.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">⏰</div>
                    <h3>Informasi Setiap Saat</h3>
                    <p>Informasi yang wajib tersedia setiap saat dan dapat diakses oleh publik sesuai dengan peraturan yang berlaku.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">📝</div>
                    <h3>Permohonan Informasi</h3>
                    <p>Ajukan permohonan informasi publik dengan mudah melalui formulir yang telah disediakan secara online.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">💬</div>
                    <h3>Keberatan Informasi</h3>
                    <p>Sampaikan keberatan atas layanan informasi yang Anda terima dengan prosedur yang jelas dan terukur.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">📱</div>
                    <h3>Aplikasi Mobile</h3>
                    <p>Download aplikasi PPID Polines untuk akses informasi lebih mudah dan cepat melalui smartphone Anda.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
