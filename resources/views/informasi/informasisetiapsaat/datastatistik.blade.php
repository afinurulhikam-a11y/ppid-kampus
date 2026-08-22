@extends('layouts.app')

@section('title', 'Data Statistik - PPID Polines')

@section('content')

<section class="features">
    <div class="features-container">

        <h1 class="section-title" style="text-align:center; color:#03428B; margin-bottom: 40px;">Data Statistik di Lingkungan Politeknik Negeri Semarang</h1>

        <div class="content-section">
            
            <!-- Data Statistik Kepegawaian -->
            <div class="statistik-section">
                <h3 class="statistik-title">Data Statistik Kepegawaian</h3>
                <div class="chart-container">
                    <img src="{{ asset('assets/kepegawaian.png') }}" alt="Jumlah Sumber Daya Manusia di Politeknik Negeri Semarang Tahun 2024" class="chart-image">
                </div>
            </div>

            <!-- Data Statistik Keuangan -->
            <div class="statistik-section">
                <h3 class="statistik-title">Data Statistik Keuangan</h3>
                <div class="chart-container">
                    <img src="{{ asset('assets/keuangan.png') }}" alt="Statistik Keuangan Polines TA 2023-2024" class="chart-image">
                </div>
            </div>

            <!-- Data Statistik Kemahasiswaan -->
            <div class="statistik-section">
                <h3 class="statistik-title">Data Statistik Kemahasiswaan</h3>
                <div class="chart-container">
                    <img src="{{ asset('assets/kemahasiswaan.png') }}" alt="Jumlah Mahasiswa Politeknik Negeri Semarang Tahun 2024" class="chart-image">
                </div>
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
.statistik-section {
    margin-bottom: 60px;
    padding-bottom: 40px;
    border-bottom: 2px solid #f0f0f0;
}

.statistik-section:last-of-type {
    border-bottom: none;
}

.statistik-title {
    font-size: 20px;
    font-weight: 600;
    color: #03428B;
    margin-bottom: 24px;
    padding-left: 16px;
    border-left: 4px solid #03428B;
}

.chart-container {
    max-width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    background: white;
    padding: 24px;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
}

.chart-image {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
}

.btn-back {
    display: inline-block;
    padding: 12px 28px;
    background: #6c757d;
    color: white !important;
    text-decoration: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-back:hover {
    background: #5a6268;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
}

.btn-back i {
    margin-right: 8px;
}

@media (max-width: 768px) {
    .statistik-section {
        margin-bottom: 40px;
        padding-bottom: 30px;
    }

    .statistik-title {
        font-size: 18px;
    }

    .chart-container {
        padding: 16px;
    }
}
</style>

@endsection

