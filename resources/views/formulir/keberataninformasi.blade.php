@extends('layouts.app')

@section('title', 'Formulir Pernyataan Keberatan - PPID Polines')

@section('content')

<section class="features">
    <div class="features-container">
        <h1 class="section-title">FORMULIR PERNYATAAN KEBERATAN ATAS PERMOHONAN INFORMASI</h1>
        <p class="section-subtitle">Silakan isi formulir di bawah ini untuk mengajukan pernyataan keberatan atas permohonan informasi</p>
        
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
            <ul style="margin: 8px 0 0 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        
        <div class="content-section">
            <form action="{{ route('keberatan.submit', ['locale' => app()->getLocale()]) }}" method="POST" class="info-request-form">
                @csrf
                
                <div class="form-section">
                    <h2 class="form-section-title">A. INFORMASI PENGAJUAN KEBERATAN</h2>
                    
                    <div class="info-box-helper" style="background: #e3f2fd; border-left: 4px solid #2196F3; padding: 16px; margin-bottom: 24px; border-radius: 8px;">
                        <h3 style="color: #1976D2; margin: 0 0 8px 0; font-size: 14px; display: flex; align-items: center; gap: 8px;">
                            <i class="fas fa-info-circle"></i> Cara Mengisi Form Keberatan
                        </h3>
                        <p style="margin: 0; font-size: 13px; color: #555; line-height: 1.8;">
                            <strong>Nomor Pendaftaran Permohonan Informasi:</strong> Isi dengan nomor permintaan informasi yang <strong>sebelumnya pernah ditolak/tidak dipenuhi</strong> (format: REQ-202601-000001). Cek email konfirmasi permintaan Anda sebelumnya.
                            <br><br>
                            <i class="fas fa-check-circle" style="color: #4CAF50;"></i> Nomor registrasi keberatan akan otomatis dibuat sistem setelah Anda submit (format: OBJ-202601-000001).
                        </p>
                    </div>

                    <div class="form-group">
                        <label for="nomor_pendaftaran" class="form-label">
                            Nomor Pendaftaran Permohonan Informasi <span class="required">*</span>
                        </label>
                        <input type="text" id="nomor_pendaftaran" name="nomor_pendaftaran" class="form-input" required placeholder="Contoh: REQ-202601-000001">
                        <small class="form-hint" style="display: block; margin-top: 6px; color: #666; font-size: 12px;" id="nomor-hint">
                            <i class="fas fa-arrow-right"></i> Masukkan nomor permintaan informasi yang sebelumnya pernah Anda ajukan (cek email konfirmasi)
                        </small>
                        <small class="form-hint" style="display: none; margin-top: 6px; color: #4CAF50; font-size: 12px;" id="nomor-success">
                            <i class="fas fa-check-circle"></i> <span id="permintaan-info"></span>
                        </small>
                        <small class="form-hint" style="display: none; margin-top: 6px; color: #f44336; font-size: 12px;" id="nomor-error">
                            <i class="fas fa-exclamation-circle"></i> Nomor registrasi tidak ditemukan
                        </small>
                    </div>
                    </div>

                    <div class="form-group">
                        <label for="tujuan_penggunaan" class="form-label">Tujuan Penggunaan Informasi</label>
                        <textarea id="tujuan_penggunaan" name="tujuan_penggunaan" class="form-textarea" rows="3" placeholder="Jelaskan tujuan penggunaan informasi"></textarea>
                    </div>

                    <h3 class="form-subsection-title">Identitas Pemohon</h3>
                    
                    <div class="form-group">
                        <label for="nama" class="form-label">Nama <span class="required">*</span></label>
                        <input type="text" id="nama" name="nama" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label for="alamat" class="form-label">Alamat <span class="required">*</span></label>
                        <textarea id="alamat" name="alamat" class="form-textarea" rows="3" required></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="pekerjaan" class="form-label">Pekerjaan <span class="required">*</span></label>
                            <input type="text" id="pekerjaan" name="pekerjaan" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="telepon" class="form-label">Nomor Telepon <span class="required">*</span></label>
                            <input type="tel" id="telepon" name="telepon" class="form-input" required placeholder="Contoh: 081234567890">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email <span class="required">*</span></label>
                        <input type="email" id="email" name="email" class="form-input" required placeholder="Contoh: nama@email.com">
                        <small style="display: block; margin-top: 6px; color: #666;">Email ini dipakai untuk melacak status keberatan Anda di halaman Lacak Permohonan.</small>
                    </div>

                    <h3 class="form-subsection-title">Identitas Kuasa Pemohon <span style="font-weight: normal; font-size: 12px;">(opsional)</span></h3>
                    
                    <div class="form-group">
                        <label for="nama_kuasa" class="form-label">Nama Kuasa</label>
                        <input type="text" id="nama_kuasa" name="nama_kuasa" class="form-input">
                    </div>

                    <div class="form-group">
                        <label for="alamat_kuasa" class="form-label">Alamat Kuasa</label>
                        <textarea id="alamat_kuasa" name="alamat_kuasa" class="form-textarea" rows="3"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="telepon_kuasa" class="form-label">Nomor Telepon Kuasa</label>
                        <input type="tel" id="telepon_kuasa" name="telepon_kuasa" class="form-input" placeholder="Contoh: 081234567890">
                    </div>
                </div>

                <div class="form-section">
                    <h2 class="form-section-title">B. ALASAN PENGAJUAN KEBERATAN</h2>
                    
                    <div class="form-group">
                        <label class="form-label">Pilih alasan pengajuan keberatan <span class="required">*</span></label>
                        <div class="checkbox-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="alasan[]" value="permohonan_ditolak">
                                <span>a. Permohonan Informasi di tolak</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="alasan[]" value="informasi_berkala_tidak_disediakan">
                                <span>b. Informasi berkala tidak disediakan</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="alasan[]" value="permintaan_tidak_ditanggapi">
                                <span>c. Permintaan informasi tidak ditanggapi</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="alasan[]" value="permintaan_ditanggapi_tidak_sebagaimana">
                                <span>d. Permintaan informasi ditanggapi tidak sebagaimana yang diminta</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="alasan[]" value="permintaan_tidak_dipenuhi">
                                <span>e. Permintaan informasi tidak dipenuhi</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="alasan[]" value="biaya_tidak_wajar">
                                <span>f. Biaya yang dikenakan tidak wajar</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="alasan[]" value="informasi_melebihi_waktu">
                                <span>g. Informasi disampaikan melebihi jangka waktu yang ditentukan</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h2 class="form-section-title">C. HARI/TANGGAL TANGGAPAN ATAS KEBERATAN AKAN DIBERIKAN</h2>
                    
                    <div class="form-group">
                        <label for="tanggal_tanggapan" class="form-label">
                            Tanggal Tanggapan <span class="required">*</span>
                        </label>
                        <input type="datetime-local" id="tanggal_tanggapan" name="tanggal_tanggapan" class="form-input" required readonly style="background: #f5f5f5;">
                        <small class="form-hint" style="display: block; margin-top: 6px; color: #666; font-size: 12px;">
                            <i class="fas fa-lightbulb"></i> Tanggal ini akan otomatis terisi dari tanggal balasan permintaan informasi Anda
                        </small>
                    </div>
                </div>

                <div class="form-actions">
                    <x-recaptcha action="keberatan_informasi" />

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i> Kirim Pernyataan Keberatan
                    </button>
                    <button type="reset" class="btn-reset">
                        <i class="fas fa-undo"></i> Reset Form
                    </button>
                </div>
            </form>
        </div>

    </div>
</section>

<style>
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

.form-subsection-title {
    font-size: 15px;
    font-weight: 600;
    color: #333;
    margin-top: 24px;
    margin-bottom: 16px;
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

.checkbox-group {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.checkbox-label {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 16px;
    border: 1.5px solid #ddd;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    background: #fff;
}

.checkbox-label:hover {
    border-color: #0066cc;
    background: #f8f9ff;
}

.checkbox-label input[type="checkbox"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
    accent-color: #0066cc;
    margin-top: 2px;
    flex-shrink: 0;
}

.checkbox-label span {
    flex: 1;
    font-size: 14px;
    color: #333;
    line-height: 1.5;
}

.checkbox-label input[type="checkbox"]:checked ~ span {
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

<script nonce="{{ Vite::cspNonce() }}">
// Prevent double submission
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.info-request-form');
    const submitBtn = form.querySelector('.btn-submit');
    const nomorPendaftaranInput = document.getElementById('nomor_pendaftaran');
    const tanggalTanggapanInput = document.getElementById('tanggal_tanggapan');
    const nomorHint = document.getElementById('nomor-hint');
    const nomorSuccess = document.getElementById('nomor-success');
    const nomorError = document.getElementById('nomor-error');
    const permintaanInfo = document.getElementById('permintaan-info');
    let isSubmitting = false;
    let fetchTimeout = null;

    // Auto-fill tanggal tanggapan when nomor pendaftaran is entered
    nomorPendaftaranInput.addEventListener('input', function() {
        const nomorRegistrasi = this.value.trim();
        
        // Clear previous timeout
        if (fetchTimeout) {
            clearTimeout(fetchTimeout);
        }

        // Hide all hints
        nomorHint.style.display = 'none';
        nomorSuccess.style.display = 'none';
        nomorError.style.display = 'none';

        // Check if input matches REQ format
        if (nomorRegistrasi.length < 10) {
            nomorHint.style.display = 'block';
            tanggalTanggapanInput.value = '';
            return;
        }

        // Debounce fetch request
        fetchTimeout = setTimeout(function() {
            fetch(`/api/permintaan/${nomorRegistrasi}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.data.replied_at) {
                        // Auto-fill tanggal tanggapan
                        tanggalTanggapanInput.value = data.data.replied_at;
                        
                        // Show success message
                        permintaanInfo.textContent = `Permohonan ditemukan - Status: ${data.data.status}`;
                        nomorSuccess.style.display = 'block';
                    } else if (data.success && !data.data.replied_at) {
                        nomorError.textContent = 'Permintaan ini belum mendapat balasan dari admin';
                        nomorError.style.display = 'block';
                        tanggalTanggapanInput.value = '';
                    } else {
                        nomorError.style.display = 'block';
                        tanggalTanggapanInput.value = '';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    nomorError.style.display = 'block';
                    tanggalTanggapanInput.value = '';
                });
        }, 500); // Wait 500ms after user stops typing
    });

    // Prevent double submission
    form.addEventListener('submit', function(e) {
        if (isSubmitting) {
            e.preventDefault();
            return false;
        }

        // Mark as submitting
        isSubmitting = true;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
        
        // Re-enable after 5 seconds as fallback
        setTimeout(function() {
            isSubmitting = false;
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Kirim Pernyataan Keberatan';
        }, 5000);
    });
});
</script>

@endsection

