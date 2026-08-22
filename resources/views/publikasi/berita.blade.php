@extends('layouts.app')

@section('title', 'Berita - PPID Polines')

@section('content')

<section class="features">
    <div class="features-container">
        <h1 class="section-title" style="text-align:center; color:#03428B; margin-bottom: 16px;">Berita PPID</h1>
        <p class="section-subtitle" style="text-align:center; font-size: 15px; color: #555; margin: 0 auto 40px auto; max-width: 800px; line-height: 1.6;">
            Temukan informasi terkini seputar kegiatan dan layanan PPID Politeknik Negeri Semarang
        </p>

        <div class="content-section">
            <!-- Search Box -->
            <div class="search-container">
                <form action="{{ url(app()->getLocale() . '/publikasi/berita') }}" method="GET" class="search-form">
                    <div class="search-input-wrapper">
                        <i class="fas fa-search search-icon"></i>
                        <input 
                            type="text" 
                            name="search" 
                            id="search"
                            aria-label="Cari berita"
                            class="search-input" 
                            placeholder="Cari berita..." 
                            value="{{ request('search') }}">
                        <button type="submit" class="search-btn">
                            Cari
                        </button>
                    </div>
                </form>
            </div>

            <!-- News Grid -->
            @if($news->count() > 0)
                <div class="news-grid">
                    @foreach($news as $item)
                        <article class="news-card">
                            <div class="news-image">
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}">
                                @else
                                    <img src="{{ asset('assets/default-news.jpg') }}" alt="{{ $item->title }}">
                                @endif
                                <div class="news-date">
                                    <i class="fas fa-calendar"></i>
                                    {{ $item->published_at->format('d M Y') }}
                                </div>
                            </div>
                            <div class="news-content">
                                <h2 class="news-title">{{ $item->title }}</h2>
                                <p class="news-excerpt">{{ Str::limit(strip_tags($item->content), 150) }}</p>
                                <div class="news-meta">
                                    <span class="news-author">
                                        <i class="fas fa-user"></i> {{ $item->user->name ?? 'Admin' }}
                                    </span>
                                    <a href="{{ url(app()->getLocale() . '/publikasi/berita/' . $item->id) }}" class="read-more">
                                        Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="pagination-container">
                    {{ $news->links() }}
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-newspaper" style="font-size: 64px; color: #ccc; margin-bottom: 16px;"></i>
                    <h3 style="color: #666; margin-bottom: 8px;">Tidak Ada Berita</h3>
                    <p style="color: #999;">
                        @if(request('search'))
                            Tidak ditemukan berita dengan kata kunci "{{ request('search') }}"
                        @else
                            Belum ada berita yang dipublikasikan
                        @endif
                    </p>
                </div>
            @endif
        </div>
    </div>
</section>

<style>
.search-container {
    max-width: 700px;
    margin: 0 auto 50px auto;
    padding: 0 20px;
}

.search-form {
    width: 100%;
}

.search-input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    background: white;
    border: 2px solid #e0e0e0;
    border-radius: 50px;
    padding: 4px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.search-input-wrapper:focus-within {
    border-color: #03428B;
    box-shadow: 0 4px 16px rgba(3, 66, 139, 0.15);
}

.search-icon {
    position: absolute;
    left: 20px;
    color: #999;
    font-size: 16px;
}

.search-input {
    flex: 1;
    border: none;
    outline: none;
    padding: 14px 20px 14px 50px;
    font-size: 15px;
    border-radius: 50px;
    background: transparent;
}

.search-input::placeholder {
    color: #999;
}

.search-btn {
    background: linear-gradient(135deg, #03428B 0%, #0066cc 100%);
    color: white;
    border: none;
    padding: 12px 32px;
    border-radius: 50px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.search-btn:hover {
    background: linear-gradient(135deg, #F8C300 0%, #FFA500 100%);
    color: #03428B;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(248, 195, 0, 0.4);
}

.news-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 30px;
    margin-bottom: 40px;
}

.news-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.news-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.15);
}

.news-image {
    position: relative;
    width: 100%;
    height: 200px;
    overflow: hidden;
}

.news-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.news-card:hover .news-image img {
    transform: scale(1.1);
}

.news-date {
    position: absolute;
    top: 12px;
    right: 12px;
    background: rgba(3, 66, 139, 0.9);
    color: white;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
}

.news-date i {
    margin-right: 4px;
}

.news-content {
    padding: 20px;
}

.news-title {
    font-size: 18px;
    font-weight: 600;
    color: #03428B;
    margin-bottom: 12px;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.news-excerpt {
    font-size: 14px;
    color: #666;
    line-height: 1.6;
    margin-bottom: 16px;
}

.news-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 16px;
    border-top: 1px solid #f0f0f0;
}

.news-author {
    font-size: 13px;
    color: #999;
}

.news-author i {
    margin-right: 4px;
}

.read-more {
    font-size: 14px;
    color: #03428B;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.read-more:hover {
    color: #F8C300;
}

.read-more i {
    margin-left: 4px;
    transition: transform 0.3s ease;
}

.read-more:hover i {
    transform: translateX(4px);
}

.empty-state {
    text-align: center;
    padding: 80px 20px;
}

.pagination-container {
    display: flex;
    justify-content: center;
    margin-top: 40px;
}

@media (max-width: 768px) {
    .news-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .news-meta {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
}
</style>

@endsection
