@extends('layouts.app')

@section('content')
<section class="features" style="padding-top: 140px; padding-bottom: 80px;">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Standar Pelayanan</h1>
        </div>

        <!-- Jadwal Pelayanan Section -->
        <div class="section-block">
            <h2 class="section-heading">Jadwal Pelayanan Informasi Publik</h2>
            <div class="jadwal-container">
                <img 
                    src="{{ asset('assets/BANNER JAM PELAYANAN PPID - TAMPILAN.png') }}" 
                    alt="Jam Pelayanan Informasi Publik"
                    class="jadwal-image"
                >
            </div>
        </div>

        <!-- Standar Pelayanan Publik Section -->
        <div class="section-block">
            <h2 class="section-heading">Standar Pelayanan Publik</h2>
            <div class="pdf-viewer-container">
                <iframe title="Standar Pelayanan Informasi Publik (PDF)" 
                    src="{{ asset('assets/documents/SPP Polines 2021.pdf') }}" 
                    width="100%" 
                    height="800px"
                    style="border: none; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);"
                    type="application/pdf">
                </iframe>
                <div class="pdf-fallback">
                    <p>Browser Anda tidak mendukung tampilan PDF.</p>
                    <a href="{{ asset('assets/documents/SPP Polines 2021.pdf') }}" class="btn-download" download>
                        <i class="fas fa-download"></i> Download PDF
                    </a>
                </div>
            </div>
        </div>

        <div class="info-note">
            <p><strong>Catatan:</strong> Untuk melihat dokumen dengan lebih jelas, silakan download PDF di atas atau gunakan tombol zoom pada viewer.</p>
        </div>
    </div>
</section>

<style>
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
}

.page-header {
    margin-bottom: 40px;
}

.page-title {
    font-size: 36px;
    font-weight: 700;
    color: #0088CC;
    margin: 0;
}

.section-block {
    margin-bottom: 48px;
}

.section-heading {
    font-size: 20px;
    font-weight: 700;
    color: #333;
    margin: 0 0 24px 0;
}

.jadwal-container {
    background: white;
    padding: 0;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.jadwal-image {
    width: 100%;
    height: auto;
    display: block;
}

.pdf-viewer-container {
    position: relative;
    background: #f5f5f5;
    border-radius: 8px;
    overflow: hidden;
}

.pdf-viewer-container iframe {
    display: block;
    background: white;
}

.pdf-fallback {
    display: none;
    text-align: center;
    padding: 48px 24px;
}

.pdf-fallback p {
    font-size: 16px;
    color: #666;
    margin-bottom: 24px;
}

.btn-download {
    display: inline-block;
    padding: 12px 32px;
    background: #0088CC;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 16px;
    font-weight: 600;
    transition: background 0.3s ease;
}

.btn-download:hover {
    background: #006699;
}

.btn-download i {
    margin-right: 8px;
}

.info-note {
    background: #f0f7ff;
    border-left: 4px solid #0088CC;
    padding: 16px 20px;
    border-radius: 4px;
}

.info-note p {
    margin: 0;
    font-size: 14px;
    color: #555;
}

.info-note strong {
    color: #0088CC;
}

@media (max-width: 768px) {
    .page-title {
        font-size: 28px;
    }

    .section-heading {
        font-size: 18px;
    }

    .pdf-viewer-container iframe {
        height: 500px;
    }
}

/* Detect if browser doesn't support PDF viewing */
@supports not (display: block) {
    .pdf-viewer-container iframe {
        display: none;
    }
    .pdf-fallback {
        display: block;
    }
}
</style>

<script nonce="{{ Vite::cspNonce() }}">
// Fallback for browsers that don't support PDF viewing
document.addEventListener('DOMContentLoaded', function() {
    const iframe = document.querySelector('.pdf-viewer-container iframe');
    const fallback = document.querySelector('.pdf-fallback');
    
    if (iframe && fallback) {
        // Check if PDF loaded successfully
        iframe.addEventListener('error', function() {
            iframe.style.display = 'none';
            fallback.style.display = 'block';
        });
        
        // Timeout fallback
        setTimeout(function() {
            try {
                if (iframe.contentDocument === null) {
                    iframe.style.display = 'none';
                    fallback.style.display = 'block';
                }
            } catch (e) {
                // Cross-origin error means PDF is loading from external source
            }
        }, 3000);
    }
});
</script>
@endsection
