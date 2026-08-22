@extends('layouts.app')

@section('title', __('messages.request_form.title') . ' - PPID Polines')

@section('content')

<section class="features">
    <div class="features-container">
        <h1 class="section-title">{{ __('messages.request_form.title') }}</h1>
        <p class="section-subtitle">{{ __('messages.request_form.subtitle') }}</p>
        
        @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <ul class="u-margin">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        
        <div class="content-section">
            <form action="{{ route('permintaan.submit', ['locale' => app()->getLocale()]) }}" method="POST" class="info-request-form">
                @csrf
                
                <div class="form-section">
                    <h2 class="form-section-title">A. RINCIAN INFORMASI YANG DIBUTUHKAN</h2>
                    
                    <div class="form-group">
                        <label for="rincian_informasi" class="form-label">1. Rincian Informasi yang Dibutuhkan <span class="required">*</span></label>
                        <textarea id="rincian_informasi" name="rincian_informasi" class="form-textarea" rows="4" required placeholder="Jelaskan informasi yang Anda butuhkan secara detail"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="tujuan" class="form-label">2. Alasan Permohonan / Keperluan Informasi<span class="required">*</span></label>
                        <textarea id="tujuan" name="tujuan" class="form-textarea" rows="3" required placeholder="Jelaskan untuk apa informasi tersebut akan digunakan"></textarea>
                    </div>
                </div>

                <div class="form-section">
                    <h2 class="form-section-title">B. DATA PEMOHON</h2>
                    
                    <div class="form-group">
                        <label for="nama" class="form-label">Nama Lengkap <span class="required">*</span></label>
                        <input type="text" id="nama" name="nama" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label for="nik" class="form-label">Nomor KTP/NIK <span class="required">*</span></label>
                        <input type="text" id="nik" name="nik" class="form-input" required maxlength="16" placeholder="16 digit nomor KTP/NIK">
                    </div>

                    <div class="form-group">
                        <label for="alamat" class="form-label">Alamat Lengkap <span class="required">*</span></label>
                        <textarea id="alamat" name="alamat" class="form-textarea" rows="3" required></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="telepon" class="form-label">Nomor Telepon <span class="required">*</span></label>
                            <input type="tel" id="telepon" name="telepon" class="form-input" required placeholder="Contoh: 081234567890">
                        </div>
                        <div class="form-group">
                            <label for="email" class="form-label">Email <span class="required">*</span></label>
                            <input type="email" id="email" name="email" class="form-input" required placeholder="contoh@email.com">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="nama_lembaga" class="form-label">Nama Lembaga/Instansi/Perusahaan</label>
                        <input type="text" id="nama_lembaga" name="nama_lembaga" class="form-input" placeholder="Kosongkan jika pemohon perorangan">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Pengguna Informasi <span class="required">*</span></label>
                        <div class="radio-group-inline">
                            <label class="radio-label-inline">
                                <input type="radio" name="pengguna_informasi" value="perorangan" required>
                                <span>Perorangan</span>
                            </label>
                            <label class="radio-label-inline">
                                <input type="radio" name="pengguna_informasi" value="lembaga" required>
                                <span>Lembaga/Instansi/Perusahaan</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h2 class="form-section-title">C. CARA MEMPEROLEH INFORMASI</h2>
                    
                    <div class="form-group">
                        <label class="form-label">Pilih cara memperoleh informasi <span class="required">*</span></label>
                        <div class="radio-group">
                            <label class="radio-label">
                                <input type="radio" name="cara_memperoleh" value="langsung" required>
                                <span>Langsung</span>
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="cara_memperoleh" value="email" required>
                                <span>Email</span>
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="cara_memperoleh" value="fax" required>
                                <span>Fax</span>
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="cara_memperoleh" value="via_pos" required>
                                <span>Via Pos</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h2 class="form-section-title">D. FORMAT BAHAN INFORMASI</h2>
                    
                    <div class="form-group">
                        <label class="form-label">Pilih format bahan informasi <span class="required">*</span></label>
                        <div class="radio-group-inline">
                            <label class="radio-label-inline">
                                <input type="radio" name="format_informasi" value="tercetak" required>
                                <span>Tercetak</span>
                            </label>
                            <label class="radio-label-inline">
                                <input type="radio" name="format_informasi" value="terekam" required>
                                <span>Terekam</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <x-recaptcha action="permintaan_informasi" />

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i> Kirim Permohonan
                    </button>
                    <button type="reset" class="btn-reset">
                        <i class="fas fa-undo"></i> Reset Form
                    </button>
                </div>
            </form>
        </div>

    </div>
</section>

<script nonce="{{ Vite::cspNonce() }}">
document.addEventListener('DOMContentLoaded', function() {
    const caraMemperolehRadios = document.querySelectorAll('input[name="cara_memperoleh"]');
    const formatTercetakRadio = document.querySelector('input[name="format_informasi"][value="tercetak"]');
    const formatTerekamRadio = document.querySelector('input[name="format_informasi"][value="terekam"]');

    function updateFormatOptions() {
        const selectedCara = document.querySelector('input[name="cara_memperoleh"]:checked');
        
        if (!selectedCara) {
            // Reset jika belum ada pilihan
            enableAllFormats();
            return;
        }

        const cara = selectedCara.value;
        
        // Reset semua format
        formatTercetakRadio.disabled = false;
        formatTerekamRadio.disabled = false;
        formatTercetakRadio.parentElement.style.opacity = '1';
        formatTerekamRadio.parentElement.style.opacity = '1';
        formatTercetakRadio.parentElement.style.cursor = 'pointer';
        formatTerekamRadio.parentElement.style.cursor = 'pointer';

        // Uncheck semua format
        formatTercetakRadio.checked = false;
        formatTerekamRadio.checked = false;

        switch(cara) {
            case 'langsung':
                // Bisa pilih tercetak atau terekam
                break;
            
            case 'email':
                // Hanya terekam
                formatTercetakRadio.disabled = true;
                formatTercetakRadio.parentElement.style.opacity = '0.4';
                formatTercetakRadio.parentElement.style.cursor = 'not-allowed';
                formatTerekamRadio.checked = true;
                break;
            
            case 'fax':
                // Bisa pilih tercetak atau terekam
                break;
            
            case 'via_pos':
                // Hanya tercetak
                formatTerekamRadio.disabled = true;
                formatTerekamRadio.parentElement.style.opacity = '0.4';
                formatTerekamRadio.parentElement.style.cursor = 'not-allowed';
                formatTercetakRadio.checked = true;
                break;
        }
    }

    function enableAllFormats() {
        formatTercetakRadio.disabled = false;
        formatTerekamRadio.disabled = false;
        formatTercetakRadio.parentElement.style.opacity = '1';
        formatTerekamRadio.parentElement.style.opacity = '1';
        formatTercetakRadio.parentElement.style.cursor = 'pointer';
        formatTerekamRadio.parentElement.style.cursor = 'pointer';
    }

    // Event listeners
    caraMemperolehRadios.forEach(radio => {
        radio.addEventListener('change', updateFormatOptions);
    });

    // Initial check
    updateFormatOptions();
});
</script>

<style nonce="{{ Vite::cspNonce() }}">
.info-request-form {
    max-width: 900px;
    margin: 0 auto;
    background: white;
    padding: 32px;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
}

.form-section {
    margin-bottom: 32px;
}

.form-section-title {
    font-size: 18px;
    font-weight: 600;
    color: #03428B;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f0f0f0;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.form-group {
    margin-bottom: 20px;
}

.form-label {
    display: block;
    font-weight: 500;
    color: #333;
    margin-bottom: 8px;
    font-size: 14px;
}

.required {
    color: #dc3545;
}

.form-input,
.form-textarea,
.form-select {
    width: 100%;
    padding: 12px 16px;
    border: 1.5px solid #ddd;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s ease;
    font-family: inherit;
}

.form-input:focus,
.form-textarea:focus,
.form-select:focus {
    outline: none;
    border-color: #0066cc;
    box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.1);
}

.form-textarea {
    resize: vertical;
    min-height: 100px;
}

.radio-group {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.radio-label {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 16px;
    border: 1.5px solid #ddd;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    background: #fff;
}

.radio-label:hover {
    border-color: #0066cc;
    background: #f8f9ff;
}

.radio-label input[type="radio"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
    accent-color: #0066cc;
}

.radio-label span {
    flex: 1;
    font-size: 14px;
    color: #333;
}

.radio-label input[type="radio"]:checked + span {
    font-weight: 600;
    color: #0066cc;
}

.radio-group-inline {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
}

.radio-label-inline {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border: 1.5px solid #ddd;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    background: #fff;
}

.radio-label-inline:hover {
    border-color: #0066cc;
    background: #f8f9ff;
}

.radio-label-inline input[type="radio"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
    accent-color: #0066cc;
}

.radio-label-inline span {
    font-size: 14px;
    color: #333;
    white-space: nowrap;
}

.radio-label-inline input[type="radio"]:checked ~ span {
    font-weight: 600;
    color: #0066cc;
}

.form-actions {
    display: flex;
    gap: 12px;
    justify-content: center;
    margin-top: 32px;
    padding-top: 24px;
    border-top: 2px solid #f0f0f0;
}

.btn-submit,
.btn-reset {
    padding: 14px 32px;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-submit {
    background: linear-gradient(135deg, #03428B 0%, #0066cc 100%);
    color: white;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(3, 66, 139, 0.3);
}

.btn-reset {
    background: #f8f9fa;
    color: #666;
    border: 1.5px solid #ddd;
}

.btn-reset:hover {
    background: #e9ecef;
    border-color: #adb5bd;
}

.alert {
    padding: 16px 20px;
    border-radius: 8px;
    margin-bottom: 24px;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    font-size: 14px;
    line-height: 1.6;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.alert i {
    font-size: 18px;
    margin-top: 2px;
}

@media (max-width: 768px) {
    .info-request-form {
        padding: 24px 20px;
    }

    .form-row {
        grid-template-columns: 1fr;
    }

    .form-actions {
        flex-direction: column;
    }

    .btn-submit,
    .btn-reset {
        width: 100%;
        justify-content: center;
    }
}
</style>

@endsection

