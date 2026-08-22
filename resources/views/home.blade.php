@extends('layouts.app')

@section('title', 'PPID Polines')

@section('content')
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1 style="color: white; text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5);">Pejabat Pengelola Informasi dan Dokumentasi</h1>
        <h2 style="font-size: 1.5rem; margin-bottom: 1.5rem; font-weight: 400; color: #FFD700; text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.4);">Politeknik Negeri Semarang</h2>
        <p style="color: white; text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.4);">Selamat datang di Portal PPID Politeknik Negeri Semarang. Kami merupakan unit pelayanan publik yang bertanggung jawab dalam pengelolaan dan pelayanan informasi di lingkungan Politeknik Negeri Semarang. Portal ini hadir sebagai wujud komitmen kami dalam melaksanakan keterbukaan informasi publik sesuai dengan Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik.</p>
        <p style="margin-top: 1rem; color: rgba(255, 255, 255, 0.9); text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.4);">Melalui portal ini, Anda dapat mengakses berbagai informasi publik yang meliputi informasi berkala, informasi serta merta, dan informasi setiap saat. Kami juga menyediakan layanan permohonan informasi dan penyelesaian keberatan informasi secara transparan dan akuntabel. Segala informasi yang tersedia telah dikategorikan dan dikelola secara profesional untuk memudahkan masyarakat dalam memperoleh informasi yang dibutuhkan.</p>
        <p style="margin-top: 1rem; font-weight: 500; color: rgba(255, 255, 255, 0.9); text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.4);">Mari bersama-sama mewujudkan tata kelola pemerintahan yang baik (good governance) melalui keterbukaan informasi publik.</p>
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
                    <h3>Informasi Berkala</h2>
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
                    <div class="feature-icon">📱</div>
                    <h3>Aplikasi Mobile</h3>
                    <p>Download aplikasi PPID Polines untuk akses informasi lebih mudah dan cepat melalui smartphone Anda.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">💬</div>
                    <h3>Keberatan Informasi</h3>
                    <p>Sampaikan keberatan atas layanan informasi yang Anda terima dengan prosedur yang jelas dan terukur.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- News Section -->
    <section class="news-section">
        <div class="news-container">
            <div class="section-header">
                <h2 class="section-title">Berita Terkini</h2>
                <a href="{{ url(app()->getLocale() . '/publikasi/berita') }}" class="view-all-btn">
                    Lihat Semua <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="news-grid">
                @forelse($news as $item)
                <article class="news-card">
                    <div class="news-image">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}">
                        @else
                            <img src="{{ asset('assets/news-placeholder.jpg') }}" alt="{{ $item->title }}">
                        @endif
                    </div>
                    <div class="news-content">
                        <div class="news-meta">
                            <span class="news-date">
                                <i class="fas fa-calendar"></i> 
                                {{ $item->published_at->format('d F Y') }}
                            </span>
                        </div>
                        <h2 class="news-title">{{ $item->title }}</h3>
                        <p class="news-excerpt">{{ Str::limit(strip_tags($item->content), 100) }}</p>
                        <a href="{{ url(app()->getLocale() . '/publikasi/berita/' . $item->id) }}" class="news-link">
                            Baca Selengkapnya <i class="fas fa-chevron-right"></i>
                        </a>
                    </div>
                </article>
                @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: #666;">
                    <i class="fas fa-newspaper" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                    <p>Belum ada berita yang dipublikasikan.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
