@extends('layouts.app')

@section('title', 'Jadwal Pelayanan Informasi Publik - PPID Polines')

@section('content')

<section class="features">
    <div class="features-container">

        <h2 class="section-title" style="text-align:center; color:#03428B; margin-bottom: 40px;">Jadwal Pelayanan Informasi Publik</h2>

        <div class="content-section">
            
            <div class="jadwal-container">
                <img src="{{ asset('assets/banner-jam.png') }}" alt="Jadwal Pelayanan Informasi Publik PPID Polines" class="jadwal-image">
            </div>

            <div style="text-align: center; margin-top: 40px;">
                <a href="{{ url(app()->getLocale() . '/informasi/informasisetiapsaat') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali ke Informasi Setiap Saat
                </a>
            </div>

        </div>

    </div>
</section>

<style>
.jadwal-container {
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0 auto;
    max-width: 1200px;
}

.jadwal-image {
    max-width: 100%;
    height: auto;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.jadwal-image:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.15);
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 32px;
    background: linear-gradient(135deg, #03428B 0%, #0066cc 100%);
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(3, 66, 139, 0.2);
}

.btn-back:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(3, 66, 139, 0.3);
}

@media (max-width: 768px) {
    .jadwal-container {
        padding: 0 10px;
    }
}
</style>

@endsection
