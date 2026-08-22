@extends('layouts.app')

@section('title', 'Fasilitas Layanan Informasi Publik - PPID Polines')

@section('content')

<section class="features">
    <div class="features-container">

        <h2 class="section-title" style="text-align:center; color:#03428B; margin-bottom: 40px;">Fasilitas Umum di Lingkungan Politeknik Negeri Semarang</h2>

        <div class="content-section">
            
            <!-- Resepsionis Section -->
            <div class="fasilitas-section">
                <h3 class="fasilitas-subtitle">Resepsionis</h3>
                
                <div class="facility-item">
                    <div class="facility-image">
                        <img src="{{ asset('assets/resepsionis1.png') }}" alt="Ruang Pelayanan dan Pusat Informasi Layanan PPID">
                    </div>
                    <p class="facility-caption">Ruang Pelayanan dan Pusat Informasi Layanan PPID</p>
                </div>

                <div class="facility-item">
                    <div class="facility-image">
                        <img src="{{ asset('assets/resepsionis2.png') }}" alt="Ruang Pelayanan dan Pusat Informasi Layanan PPID">
                    </div>
                    <p class="facility-caption">Ruang Pelayanan dan Pusat Informasi Layanan PPID</p>
                </div>

                <div class="facility-item">
                    <div class="facility-image">
                        <img src="{{ asset('assets/resepsionis3.png') }}" alt="Ruang Pelayanan dan Pusat Informasi Layanan PPID">
                    </div>
                    <p class="facility-caption">Ruang Pelayanan dan Pusat Informasi Layanan PPID</p>
                </div>
            </div>

            <!-- Disabilitas Section -->
            <div class="fasilitas-section">
                <h3 class="fasilitas-subtitle">Fasilitas Difabel</h3>
                
                <div class="facility-item">
                    <div class="facility-image">
                        <img src="{{ asset('assets/disabilitas.png') }}" alt="Fasilitas untuk Penyandang Disabilitas">
                    </div>
                    <p class="facility-caption">Fasilitas untuk Penyandang Disabilitas</p>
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
.fasilitas-section {
    margin-bottom: 60px;
}

.fasilitas-subtitle {
    font-size: 24px;
    font-weight: 600;
    color: #03428B;
    text-align: center;
    margin-bottom: 40px;
    padding-bottom: 12px;
    border-bottom: 3px solid #03428B;
    display: inline-block;
    width: 100%;
}

.facility-item {
    margin-bottom: 40px;
    text-align: center;
}

.facility-image {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 16px;
}

.facility-image img {
    max-width: 100%;
    height: auto;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.facility-image img:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.15);
}

.facility-caption {
    font-size: 15px;
    color: #555;
    font-weight: 500;
    margin: 0;
    padding: 0 20px;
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
    .fasilitas-subtitle {
        font-size: 20px;
    }

    .facility-caption {
        font-size: 14px;
    }

    .facility-item {
        margin-bottom: 30px;
    }
}
</style>

@endsection

