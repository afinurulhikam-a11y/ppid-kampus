@extends('layouts.app')

@section('title', 'Lacak Permohonan - PPID Polines')

@section('content')

<section class="features">
    <div class="features-container">

        <h1 class="section-title" style="text-align:center; color:#03428B; margin-bottom: 16px;">Lacak Permohonan Anda</h1>

        <div class="content-section">
            <p style="text-align:center; font-size: 15px; color: #555; margin: 0 auto 40px auto; max-width: 800px; line-height: 1.6;">
                Masukkan nomor registrasi dan email yang Anda gunakan saat mengajukan permohonan untuk melacak status permohonan Anda.
            </p>

            <div class="tracking-form-container">
                @if($errors->any())
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('tracking.check', ['locale' => app()->getLocale()]) }}" method="POST" class="tracking-form">
                    @csrf
                    
                    <div class="form-group">
                        <label for="nomor_registrasi">
                            <i class="fas fa-hashtag"></i> Nomor Registrasi
                        </label>
                        <input 
                            type="text" 
                            id="nomor_registrasi" 
                            name="nomor_registrasi" 
                            class="form-control" 
                            placeholder="Contoh: REQ-202601-000001 atau OBJ-202601-000001"
                            value="{{ old('nomor_registrasi') }}"
                            required>
                        <small class="form-hint">
                            Format: REQ-YYYYMM-XXXXXX (Permintaan) atau OBJ-YYYYMM-XXXXXX (Keberatan)
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="email">
                            <i class="fas fa-envelope"></i> Email Pemohon
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-control" 
                            placeholder="email@example.com"
                            value="{{ old('email') }}"
                            required>
                        <small class="form-hint">
                            Gunakan email yang sama dengan saat mengajukan permohonan
                        </small>
                    </div>

                    <x-recaptcha action="tracking" />

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-search"></i> Lacak Permohonan
                    </button>
                </form>

                <div class="info-box">
                    <h2><i class="fas fa-info-circle"></i> Informasi Penting</h2>
                    <ul>
                        <li>Nomor registrasi dikirimkan ke email Anda setelah berhasil mengajukan permohonan</li>
                        <li>Pastikan email yang dimasukkan sama dengan email saat pengajuan</li>
                        <li>Maksimal 5 percobaan per jam untuk keamanan</li>
                        <li>Hubungi PPID jika mengalami kendala: <strong>ppid@polines.ac.id</strong></li>
                    </ul>
                </div>
            </div>

        </div>

    </div>
</section>

<style>
.tracking-form-container {
    max-width: 600px;
    margin: 0 auto;
}

.alert-error {
    background: #fee;
    border: 2px solid #fcc;
    color: #c33;
    padding: 16px 20px;
    border-radius: 8px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 14px;
}

.alert-error i {
    font-size: 20px;
}

.tracking-form {
    background: white;
    padding: 32px;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    margin-bottom: 32px;
}

.form-group {
    margin-bottom: 24px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #03428B;
    font-size: 14px;
}

.form-group label i {
    margin-right: 6px;
}

.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s ease;
}

.form-control:focus {
    outline: none;
    border-color: #03428B;
    box-shadow: 0 0 0 3px rgba(3, 66, 139, 0.1);
}

.form-hint {
    display: block;
    margin-top: 6px;
    font-size: 12px;
    color: #6c757d;
}

.btn-submit {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #03428B 0%, #0066cc 100%);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(3, 66, 139, 0.3);
}

.info-box {
    background: #f8f9fa;
    padding: 24px;
    border-radius: 12px;
    border-left: 4px solid #F8C300;
}

.info-box h4 {
    color: #03428B;
    margin-bottom: 16px;
    font-size: 16px;
}

.info-box h4 i {
    margin-right: 8px;
    color: #F8C300;
}

.info-box ul {
    margin: 0;
    padding-left: 20px;
}

.info-box li {
    margin-bottom: 8px;
    font-size: 14px;
    color: #555;
    line-height: 1.6;
}

@media (max-width: 768px) {
    .tracking-form {
        padding: 24px 20px;
    }
    
    .info-box {
        padding: 20px 16px;
    }
}
</style>

@endsection
