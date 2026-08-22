@php use Illuminate\Support\Str; @endphp
@extends('layouts.app')

@section('title', $news->title . ' - PPID Polines')

{{-- Berita adalah halaman yang paling sering dibagikan, jadi ringkasan dan
     gambarnya dipakai sebagai pratinjau tautan. --}}
@section('description', Str::limit(strip_tags($news->excerpt), 155))
@if($news->image)
    @section('og_image', asset('storage/' . $news->image))
@endif

@section('content')

<section class="features">
    <div class="features-container">
        <div class="content-section">
            <!-- Breadcrumb -->
            <div class="breadcrumb">
                <a href="{{ url(app()->getLocale()) }}">Beranda</a>
                <i class="fas fa-chevron-right"></i>
                <a href="{{ url(app()->getLocale() . '/publikasi/berita') }}">Berita</a>
                <i class="fas fa-chevron-right"></i>
                <span>{{ Str::limit($news->title, 50) }}</span>
            </div>

            <!-- Author & Date Info -->
            <div class="news-detail-meta" style="margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid #e0e0e0;">
                <span class="meta-item">
                    <i class="fas fa-user"></i>
                    {{ $news->user->name ?? 'Admin PPID' }}
                </span>
                <span class="meta-item">
                    <i class="fas fa-calendar"></i>
                    {{ $news->published_at->format('d F Y, H:i') }} WIB
                </span>
            </div>

            <article class="news-detail">
                <!-- News Title -->
                <h1 class="news-detail-title">{{ $news->title }}</h1>

            <!-- Featured Image -->
            @if($news->image)
            <div class="news-featured-image">
                <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}">
            </div>
            @endif

            <!-- News Content -->
            <div class="news-detail-content">
                {!! $news->content !!}
            </div>

            <!-- Back Button -->
            <div class="news-actions">
                <a href="{{ url(app()->getLocale() . '/publikasi/berita') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar Berita
                </a>
            </div>
        </article>

        <!-- Related News -->
        @if($relatedNews->count() > 0)
        <section class="related-news">
            <h2 class="related-title">Berita Terkait</h2>
            <div class="related-grid">
                @foreach($relatedNews as $item)
                <article class="related-card">
                    <div class="related-image">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}">
                        @else
                            <img src="{{ asset('assets/default-news.jpg') }}" alt="{{ $item->title }}">
                        @endif
                    </div>
                    <div class="related-content">
                        <h3 class="related-news-title">{{ $item->title }}</h3>
                        <p class="related-date">
                            <i class="fas fa-calendar"></i>
                            {{ $item->published_at->format('d M Y') }}
                        </p>
                        <a href="{{ url(app()->getLocale() . '/publikasi/berita/' . $item->id) }}" class="related-link">
                            Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
                @endforeach
            </div>
        </section>
        @endif
        </div>
    </div>
</section>

<style>
section.features {
    padding-top: 100px;
}

.breadcrumb {
    margin-bottom: 32px;
    font-size: 14px;
    color: #666;
}

.breadcrumb a {
    color: #03428B;
    text-decoration: none;
    transition: color 0.3s ease;
}

.breadcrumb a:hover {
    color: #F8C300;
}

.breadcrumb i {
    margin: 0 8px;
    font-size: 10px;
}

.breadcrumb span {
    color: #999;
}

.news-detail {
    max-width: 900px;
    margin: 0 auto;
}

.news-detail-title {
    font-size: 28px;
    font-weight: 700;
    color: #03428B;
    line-height: 1.4;
    margin-bottom: 24px;
    margin-top: 0;
}

.news-detail-meta {
    display: flex;
    gap: 24px;
    flex-wrap: wrap;
}
    border-bottom: 1px solid #e0e0e0;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    color: #666;
}

.meta-item i {
    color: #03428B;
}

.news-featured-image {
    margin-bottom: 32px;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
}

.news-featured-image img {
    width: 100%;
    height: auto;
    display: block;
}

.news-detail-content {
    font-size: 16px;
    line-height: 1.8;
    color: #333;
    margin-bottom: 40px;
}

.news-detail-content p {
    margin-bottom: 16px;
}

.news-detail-content h2,
.news-detail-content h3 {
    color: #03428B;
    margin-top: 32px;
    margin-bottom: 16px;
}

.news-detail-content img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 24px 0;
}

.news-detail-content ul,
.news-detail-content ol {
    margin-left: 24px;
    margin-bottom: 16px;
}

.news-actions {
    padding: 24px 0;
    border-top: 2px solid #f0f0f0;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: #03428B;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-back:hover {
    background: #F8C300;
    color: #03428B;
    transform: translateX(-4px);
}

.related-news {
    margin-top: 60px;
    padding-top: 40px;
    border-top: 2px solid #f0f0f0;
}

.related-title {
    font-size: 24px;
    font-weight: 700;
    color: #03428B;
    margin-bottom: 24px;
    text-align: center;
}

.related-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 24px;
}

.related-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.related-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.15);
}

.related-image {
    width: 100%;
    height: 180px;
    overflow: hidden;
}

.related-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.related-card:hover .related-image img {
    transform: scale(1.1);
}

.related-content {
    padding: 16px;
}

.related-news-title {
    font-size: 16px;
    font-weight: 600;
    color: #03428B;
    margin-bottom: 8px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.related-date {
    font-size: 12px;
    color: #999;
    margin-bottom: 12px;
}

.related-date i {
    margin-right: 4px;
}

.related-link {
    font-size: 14px;
    color: #03428B;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: all 0.3s ease;
}

.related-link:hover {
    color: #F8C300;
}

.related-link i {
    transition: transform 0.3s ease;
}

.related-link:hover i {
    transform: translateX(4px);
}

@media (max-width: 768px) {
    .news-detail-title {
        font-size: 24px;
    }

    .news-detail-meta {
        flex-direction: column;
        gap: 12px;
    }

    .related-grid {
        grid-template-columns: 1fr;
    }
}
</style>

@endsection
