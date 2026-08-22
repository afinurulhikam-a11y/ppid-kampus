@extends('layouts.app')

@section('content')
<section class="features" style="padding-top: 140px; padding-bottom: 80px;">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Survey Kepuasan Pelayanan Informasi Publik</h1>
            <p class="page-subtitle">Kami sangat menghargai masukan Anda untuk meningkatkan kualitas pelayanan kami</p>
        </div>

        <div class="survey-container">
            <form id="surveyForm" method="POST" action="{{ url(app()->getLocale() . '/publikasi/surveykepuasan/submit') }}">
                @csrf
                
                <!-- Informasi Responden -->
                <div class="survey-section">
                    <h2 class="section-title">Informasi Responden</h2>
                    
                    <div class="form-group">
                        <label for="nama">Nama <span class="required">*</span></label>
                        <input type="text" id="nama" name="nama" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email <span class="required">*</span></label>
                        <input type="email" id="email" name="email" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label for="instansi">Instansi/Lembaga</label>
                        <input type="text" id="instansi" name="instansi" class="form-input">
                    </div>

                    <div class="form-group">
                        <label for="jenis_layanan">Jenis Layanan yang Digunakan <span class="required">*</span></label>
                        <select id="jenis_layanan" name="jenis_layanan" class="form-input" required>
                            <option value="">-- Pilih Layanan --</option>
                            <option value="Permohonan Informasi">Permohonan Informasi</option>
                            <option value="Keberatan Informasi">Keberatan Informasi</option>
                            <option value="Website PPID">Website PPID</option>
                            <option value="Konsultasi Langsung">Konsultasi Langsung</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>

                <!-- Survey Kepuasan -->
                <div class="survey-section">
                    <h2 class="section-title">Penilaian Kepuasan Layanan</h2>
                    <p class="section-desc">Berikan penilaian Anda untuk setiap aspek pelayanan berikut (1 = Sangat Tidak Puas, 5 = Sangat Puas)</p>

                    <!-- Pertanyaan 1 -->
                    <div class="question-group">
                        <label class="question-label">1. Kemudahan akses informasi <span class="required">*</span></label>
                        <div class="rating-group">
                            <label class="rating-option">
                                <input type="radio" name="akses_informasi" value="1" required>
                                <span class="rating-text">1</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="akses_informasi" value="2">
                                <span class="rating-text">2</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="akses_informasi" value="3">
                                <span class="rating-text">3</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="akses_informasi" value="4">
                                <span class="rating-text">4</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="akses_informasi" value="5">
                                <span class="rating-text">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pertanyaan 2 -->
                    <div class="question-group">
                        <label class="question-label">2. Kecepatan pelayanan <span class="required">*</span></label>
                        <div class="rating-group">
                            <label class="rating-option">
                                <input type="radio" name="kecepatan_pelayanan" value="1" required>
                                <span class="rating-text">1</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="kecepatan_pelayanan" value="2">
                                <span class="rating-text">2</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="kecepatan_pelayanan" value="3">
                                <span class="rating-text">3</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="kecepatan_pelayanan" value="4">
                                <span class="rating-text">4</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="kecepatan_pelayanan" value="5">
                                <span class="rating-text">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pertanyaan 3 -->
                    <div class="question-group">
                        <label class="question-label">3. Kejelasan informasi yang diberikan <span class="required">*</span></label>
                        <div class="rating-group">
                            <label class="rating-option">
                                <input type="radio" name="kejelasan_informasi" value="1" required>
                                <span class="rating-text">1</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="kejelasan_informasi" value="2">
                                <span class="rating-text">2</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="kejelasan_informasi" value="3">
                                <span class="rating-text">3</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="kejelasan_informasi" value="4">
                                <span class="rating-text">4</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="kejelasan_informasi" value="5">
                                <span class="rating-text">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pertanyaan 4 -->
                    <div class="question-group">
                        <label class="question-label">4. Sikap dan keramahan petugas <span class="required">*</span></label>
                        <div class="rating-group">
                            <label class="rating-option">
                                <input type="radio" name="sikap_petugas" value="1" required>
                                <span class="rating-text">1</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="sikap_petugas" value="2">
                                <span class="rating-text">2</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="sikap_petugas" value="3">
                                <span class="rating-text">3</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="sikap_petugas" value="4">
                                <span class="rating-text">4</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="sikap_petugas" value="5">
                                <span class="rating-text">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pertanyaan 5 -->
                    <div class="question-group">
                        <label class="question-label">5. Kemudahan prosedur pelayanan <span class="required">*</span></label>
                        <div class="rating-group">
                            <label class="rating-option">
                                <input type="radio" name="prosedur_pelayanan" value="1" required>
                                <span class="rating-text">1</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="prosedur_pelayanan" value="2">
                                <span class="rating-text">2</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="prosedur_pelayanan" value="3">
                                <span class="rating-text">3</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="prosedur_pelayanan" value="4">
                                <span class="rating-text">4</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="prosedur_pelayanan" value="5">
                                <span class="rating-text">5</span>
                            </label>
                        </div>
                    </div>

                    <!-- Pertanyaan 6 -->
                    <div class="question-group">
                        <label class="question-label">6. Kualitas sarana dan prasarana <span class="required">*</span></label>
                        <div class="rating-group">
                            <label class="rating-option">
                                <input type="radio" name="sarana_prasarana" value="1" required>
                                <span class="rating-text">1</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="sarana_prasarana" value="2">
                                <span class="rating-text">2</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="sarana_prasarana" value="3">
                                <span class="rating-text">3</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="sarana_prasarana" value="4">
                                <span class="rating-text">4</span>
                            </label>
                            <label class="rating-option">
                                <input type="radio" name="sarana_prasarana" value="5">
                                <span class="rating-text">5</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Saran dan Kritik -->
                <div class="survey-section">
                    <h2 class="section-title">Saran dan Kritik</h2>
                    
                    <div class="form-group">
                        <label for="saran">Saran untuk perbaikan pelayanan</label>
                        <textarea id="saran" name="saran" class="form-textarea" rows="5" placeholder="Tuliskan saran Anda untuk meningkatkan kualitas pelayanan kami..."></textarea>
                    </div>

                    <div class="form-group">
                        <label for="kritik">Kritik atau keluhan</label>
                        <textarea id="kritik" name="kritik" class="form-textarea" rows="5" placeholder="Sampaikan kritik atau keluhan Anda..."></textarea>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="form-actions">
                    <x-recaptcha action="survey_kepuasan" />

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i> Kirim Survey
                    </button>
                </div>
            </form>

            <div class="survey-errors" id="surveyErrors" role="alert" style="display: none;">
                <p class="survey-errors-title">
                    <i class="fas fa-exclamation-circle"></i> Periksa kembali isian berikut:
                </p>
                <ul id="surveyErrorList"></ul>
            </div>

            <div class="success-message" id="successMessage" style="display: none;">
                <div class="success-content">
                    <i class="fas fa-check-circle"></i>
                    <h3>Terima Kasih!</h3>
                    <p>Survey Anda telah berhasil dikirim. Masukan Anda sangat berarti bagi kami.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.container {
    max-width: 900px;
    margin: 0 auto;
    padding: 0 24px;
}

.page-header {
    margin-bottom: 40px;
    text-align: center;
}

.page-title {
    font-size: 36px;
    font-weight: 700;
    color: #0088CC;
    margin: 0 0 16px 0;
}

.page-subtitle {
    font-size: 16px;
    color: #666;
    margin: 0;
    line-height: 1.6;
}

.survey-container {
    background: white;
    border-radius: 12px;
    padding: 40px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
}

.survey-section {
    margin-bottom: 40px;
    padding-bottom: 40px;
    border-bottom: 1px solid #e0e0e0;
}

.survey-section:last-of-type {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.section-title {
    font-size: 24px;
    font-weight: 700;
    color: #333;
    margin: 0 0 8px 0;
}

.section-desc {
    font-size: 14px;
    color: #666;
    margin: 0 0 24px 0;
    font-style: italic;
}

.form-group {
    margin-bottom: 24px;
}

.form-group label {
    display: block;
    font-size: 15px;
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
}

.required {
    color: #e74c3c;
}

.form-input {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e0e0e0;
    border-radius: 6px;
    font-size: 15px;
    transition: border-color 0.3s ease;
    font-family: inherit;
}

.form-input:focus {
    outline: none;
    border-color: #0088CC;
}

.form-textarea {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e0e0e0;
    border-radius: 6px;
    font-size: 15px;
    transition: border-color 0.3s ease;
    font-family: inherit;
    resize: vertical;
}

.form-textarea:focus {
    outline: none;
    border-color: #0088CC;
}

.question-group {
    margin-bottom: 32px;
}

.question-label {
    display: block;
    font-size: 15px;
    font-weight: 600;
    color: #333;
    margin-bottom: 16px;
}

.rating-group {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
}

.rating-option {
    display: flex;
    flex-direction: column;
    align-items: center;
    cursor: pointer;
    padding: 12px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    transition: all 0.3s ease;
    min-width: 60px;
}

.rating-option:hover {
    border-color: #0088CC;
    background: #f0f7ff;
}

.rating-option input[type="radio"] {
    margin: 0 0 8px 0;
    cursor: pointer;
}

.rating-option input[type="radio"]:checked ~ .rating-text {
    color: #0088CC;
    font-weight: 700;
}

.rating-option:has(input[type="radio"]:checked) {
    border-color: #0088CC;
    background: #f0f7ff;
}

.rating-text {
    font-size: 16px;
    font-weight: 600;
    color: #666;
}

.form-actions {
    text-align: center;
    margin-top: 32px;
}

.btn-submit {
    padding: 14px 48px;
    background: linear-gradient(135deg, #0088CC 0%, #006699 100%);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 4px 12px rgba(0, 136, 204, 0.3);
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0, 136, 204, 0.4);
}

.btn-submit:active {
    transform: translateY(0);
}

.btn-submit i {
    margin-right: 8px;
}

.success-message {
    text-align: center;
    padding: 48px 24px;
}

.success-content i {
    font-size: 64px;
    color: #27ae60;
    margin-bottom: 16px;
}

.success-content h3 {
    font-size: 28px;
    font-weight: 700;
    color: #333;
    margin: 0 0 12px 0;
}

.success-content p {
    font-size: 16px;
    color: #666;
    margin: 0;
}

@media (max-width: 768px) {
    .survey-container {
        padding: 24px;
    }

    .page-title {
        font-size: 28px;
    }

    .section-title {
        font-size: 20px;
    }

    .rating-group {
        justify-content: space-between;
    }

    .rating-option {
        min-width: 50px;
        padding: 8px;
    }

    .btn-submit {
        width: 100%;
        padding: 14px 24px;
    }
}

.survey-errors {
    margin-top: 20px;
    padding: 16px 20px;
    background: #fdecea;
    border-left: 4px solid #c62828;
    border-radius: 6px;
    color: #7f1d1d;
}
.survey-errors-title {
    margin: 0 0 8px 0;
    font-weight: 600;
}
.survey-errors ul {
    margin: 0;
    padding-left: 22px;
}
.survey-errors li {
    margin-bottom: 4px;
    line-height: 1.6;
}
</style>

<script nonce="{{ Vite::cspNonce() }}">
// Menampilkan kesalahan per kolom, bukan satu alert yang tidak menyebut
// kolom mana yang bermasalah.
function tampilkanError(data) {
    const kotak = document.getElementById('surveyErrors');
    const daftar = document.getElementById('surveyErrorList');

    daftar.innerHTML = '';

    const pesan = data.errors
        ? Object.values(data.errors).flat()
        : [data.message || 'Terjadi kesalahan saat mengirim survey'];

    pesan.forEach(function (teks) {
        const li = document.createElement('li');
        li.textContent = teks;
        daftar.appendChild(li);
    });

    kotak.style.display = 'block';
    kotak.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

document.getElementById('surveyForm').addEventListener('submit', function(e) {
    e.preventDefault();

    document.getElementById('surveyErrors').style.display = 'none';
    
    // Show loading state
    const submitBtn = this.querySelector('.btn-submit');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
    submitBtn.disabled = true;
    
    // Get form data
    const formData = new FormData(this);
    
    // Send AJAX request
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Hide form and show success message
            document.querySelector('.survey-container form').style.display = 'none';
            document.getElementById('successMessage').style.display = 'block';
            
            // Scroll to success message
            document.getElementById('successMessage').scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Reset form after 5 seconds and show it again
            setTimeout(function() {
                document.querySelector('.survey-container form').style.display = 'block';
                document.getElementById('successMessage').style.display = 'none';
                document.getElementById('surveyForm').reset();
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 5000);
        } else {
            tampilkanError(data);
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        tampilkanError({ message: 'Terjadi kesalahan saat mengirim survey. Silakan coba lagi.' });
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});
</script>
@endsection
