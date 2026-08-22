@extends('layouts.app')

@section('title', 'Kontak - PPID Polines')

@section('content')

<section class="features">
    <div class="features-container">
        <h1 class="section-title">KONTAK</h1>
        
        {{-- Kontak Information --}}
        <div class="content-section">
            <h2 class="content-subtitle">POLITEKNIK NEGERI SEMARANG</h2>
            <div class="contact-box">
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt contact-icon"></i>
                    <div class="contact-details">
                        <p>Jl. Prof. H. Soedarto SH,<br>
                        Tembalang, Semarang<br>
                        Postal Code 50275</p>
                    </div>
                </div>

                <div class="contact-item">
                    <i class="fas fa-phone contact-icon"></i>
                    <div class="contact-details">
                        <p>Tel. +62 24 7473417, 7499585, 7499586</p>
                    </div>
                </div>

                <div class="contact-item">
                    <i class="fas fa-fax contact-icon"></i>
                    <div class="contact-details">
                        <p>Fax. +62 24 7472396</p>
                    </div>
                </div>

                <div class="contact-item">
                    <i class="fas fa-envelope contact-icon"></i>
                    <div class="contact-details">
                        <p>Email : <a href="mailto:sekretariat@polines.ac.id" class="contact-link">sekretariat[at]polines.ac.id</a></p>
                    </div>
                </div>

                <div class="contact-item">
                    <i class="fas fa-globe contact-icon"></i>
                    <div class="contact-details">
                        <p>Website: <a href="https://www.polines.ac.id" target="_blank" rel="noopener noreferrer" class="contact-link">www.polines.ac.id</a></p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection

