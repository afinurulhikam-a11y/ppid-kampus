@extends('layouts.app')

@section('title', 'Informasi Setiap Saat - PPID Polines')

@section('content')

<section class="features">
    <div class="features-container">

        <h2 class="section-title" style="text-align:center; color:#03428B; margin-bottom: 16px;">INFORMASI SETIAP SAAT</h2>

        <div class="content-section">
            <p style="text-align:center; font-size: 15px; color: #555; margin: 0 auto 40px auto; max-width: 800px; line-height: 1.6;">
                Informasi yang wajib disediakan dan diumumkan secara berkala sesuai ketentuan peraturan perundang-undangan
            </p>

            <div class="table-responsive">
                <table class="info-setiap-saat-table">
                    <thead>
                        <tr>
                            <th style="width: 60px;">No.</th>
                            <th>Nama Informasi Setiap Saat</th>
                            <th style="width: 120px;">Link</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center">1.</td>
                            <td>
                                <strong>Informasi Peraturan, Keputusan dan/atau Kebijakan</strong>
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="indent">a. Risalah rapat dari proses pembentukan Peraturan Perundang-undangan dan/atau kebijakan yang dibentuk</td>
                            <td class="text-center">
                                <a href="https://drive.google.com/drive/u/0/folders/16NYMjOzdUaXMmfjnutiRcBaS5ki110Uk" class="btn-link">Lihat</a>
                            </td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="indent">b. Rancangan Peraturan Perundang-undangan dan/atau kebijakan yang dibentuk</td>
                            <td class="text-center">
                                <a href="https://drive.google.com/drive/u/0/folders/1vFvI9jHZjKKYmAfJE1VnQEIMee4bkrUJ" class="btn-link">Lihat</a>
                            </td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="indent">c. Peraturan Perundang-undangan dan/atau kebijakan yang telah diterbitkan</td>
                            <td class="text-center">
                                <a href="https://peraturan.polines.ac.id/dok" class="btn-link">Lihat</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-center">2.</td>
                            <td>
                                <strong>Informasi tentang organisasi, administrasi, kepegawaian, dan keuangan</strong>
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="indent">a. Pedoman pengelolaan organisasi, administrasi, personil dan keuangan</td>
                            <td class="text-center">
                                <a href="{{ url(app()->getLocale() . '/informasi/informasisetiapsaat/pedoman') }}" class="btn-link">Lihat</a>
                            </td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="indent">b. Profil singkat pejabat dan pegawai</td>
                            <td class="text-center">
                                <a href="https://web.polines.ac.id/id/sdm/" class="btn-link">Lihat</a>
                            </td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="indent">c. Data Statistik kepegawaian, keuangan dan mahasiswa</td>
                            <td class="text-center">
                                <a href="{{ url(app()->getLocale() . '/informasi/informasisetiapsaat/datastatistik') }}" class="btn-link">Lihat</a>
                            </td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="indent">d. Nota Kesepahaman atau Memorandum of Understanding dan/atau Perjanjian Kerja Sama</td>
                            <td class="text-center">
                                <a href="#" class="btn-link">Lihat</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-center">3.</td>
                            <td>Surat menyurat pimpinan atau pejabat Satuan Kerja</td>
                            <td class="text-center">
                                <a href="https://drive.google.com/drive/u/0/folders/1ItpH0VMhWZv6ruyy4_dBvtPYH9TC74GK" class="btn-link">Lihat</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-center">4.</td>
                            <td>Persyaratan perizinan, izin yang diterbitkan dan/atau dikeluarkan</td>
                            <td class="text-center">
                                <a href="https://sipera.polines.ac.id/login" class="btn-link">Lihat</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-center">5.</td>
                            <td>Data perbendaharaan di Polines</td>
                            <td class="text-center">
                                <a href="https://ppid.polines.ac.id/sites/default/files/SK_Perbendaharaan%20terbaru_Juli%202024%20%28KPA%20an.%20Eni%20Dwi%20Wardihani.pdf" class="btn-link">Lihat</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-center">6.</td>
                            <td>Informasi Data Inventarisasi Barang Milik Negara/td>
                            <td class="text-center">
                                <a href="#" class="btn-link">Lihat</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-center">7.</td>
                            <td>Rencana Strategis dan Rencana Kerja Polines</td>
                            <td class="text-center">
                                <a href="https://web.polines.ac.id/id/rencana-strategis/" class="btn-link">Lihat</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-center">8.</td>
                            <td>Agenda kerja pimpinan</td>
                            <td class="text-center">
                                <a href="https://drive.google.com/drive/u/0/folders/16KChi7I9es5QzZmdgHHQOP0xEkaQPYJH" class="btn-link">Lihat</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-center">9.</td>
                            <td>Jumlah, jenis, dan gambaran umum pelanggaran yang ditemukan dalam pengawasan internal serta laporan penindakannya</td>
                            <td class="text-center">
                                <a href="#" class="btn-link">Lihat</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-center">10.</td>
                            <td>Daftar serta hasil - hasil penelitian atau kajian yang dilakukan</td>
                            <td class="text-center">
                                <a href="https://p3m.polines.ac.id/#" class="btn-link">Lihat</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-center">11.</td>
                            <td>Informasi dan kebijakan yang berkaitan untuk umum</td>
                            <td class="text-center">
                                <a href="https://web.polines.ac.id/id/informasi-publik/" class="btn-link">Lihat</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-center">12.</td>
                            <td>
                                <strong>Informasi Publik lainnya di lingkungan Polines</strong>
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="indent">a. Fasilitas Pelayanan layanan informasi publik</td>
                            <td class="text-center">
                                <a href="{{ url(app()->getLocale() . '/informasi/informasisetiapsaat/layananinformasipublik') }}" class="btn-link">Lihat</a>
                            </td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="indent">b. Formulir Permohonan Informasi Publik</td>
                            <td class="text-center">
                                <a href="https://ppid.polines.ac.id/sites/default/files/Formulir%20Permintaan%20Informasi%20Publik_0.doc" class="btn-link btn-download">Download</a>
                            </td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="indent">c. Formulir Permohonan Keberatan</td>
                            <td class="text-center">
                                <a href="https://ppid.polines.ac.id/sites/default/files/Formulir%20pernyataan%20keberatan%20atas%20permohonan%20informasi.doc" class="btn-link btn-download">Download</a>
                            </td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="indent">d. Jadwal Pelayanan Informasi Publik</td>
                            <td class="text-center">
                                <a href="{{ url(app()->getLocale() . '/informasi/informasisetiapsaat/jadwalpelayanan') }}" class="btn-link">Lihat</a>
                            </td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="indent">e. Struktur Organisasi PPID Polines</td>
                            <td class="text-center">
                                <a href="{{ url(app()->getLocale() . '/profil/strukturorganisasi') }}" class="btn-link">Lihat</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-center">13.</td>
                            <td>
                                <strong>Informasi Publik Lainnya</strong>
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="indent">a. Website Polines</td>
                            <td class="text-center">
                                <a href="https://polines.ac.id" target="_blank" class="btn-link">Lihat</a>
                            </td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="indent">b. Instagram Polines</td>
                            <td class="text-center">
                                <a href="https://www.instagram.com/polinesofficial/" target="_blank" class="btn-link">Lihat</a>
                            </td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="indent">c. Youtube Channel Polines</td>
                            <td class="text-center">
                                <a href="https://www.youtube.com/@polinesofficial" target="_blank" class="btn-link">Lihat</a>
                            </td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="indent">d. TikTok Polines</td>
                            <td class="text-center">
                                <a href="https://www.tiktok.com/@polinesofficial" target="_blank" class="btn-link">Lihat</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-center">14.</td>
                            <td>Dokumentasi Kegiatan Koordinasi Rutin</td>
                            <td class="text-center">
                                <a href="#" class="btn-link">Lihat</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <p style="text-align: center; font-size: 13px; color: #888; margin-top: 32px;">
                <i class="fas fa-info-circle" style="margin-right: 6px;"></i>
                Klik tombol "Lihat" untuk mengakses informasi lebih detail
            </p>
        </div>

    </div>
</section>

<style>
.info-setiap-saat-table {
    width: 100%;
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    border-collapse: collapse;
}

.info-setiap-saat-table thead th {
    background: linear-gradient(135deg, #03428B 0%, #0066cc 100%);
    color: white;
    padding: 16px;
    font-size: 14px;
    font-weight: 600;
    text-align: left;
    border: none;
}

.info-setiap-saat-table tbody tr {
    border-bottom: 1px solid #e9ecef;
    transition: all 0.2s ease;
}

.info-setiap-saat-table tbody tr:hover {
    background-color: #f8f9ff;
}

.info-setiap-saat-table tbody tr:last-child {
    border-bottom: none;
}

.info-setiap-saat-table td {
    padding: 14px 16px;
    font-size: 14px;
    color: #333;
    vertical-align: middle;
}

.info-setiap-saat-table td.text-center {
    text-align: center;
}

.info-setiap-saat-table td.indent {
    padding-left: 40px;
}

.info-setiap-saat-table td strong {
    font-weight: 600;
    color: #03428B;
}

.btn-link {
    display: inline-block;
    padding: 6px 20px;
    background: linear-gradient(135deg, #03428B 0%, #0066cc 100%);
    color: white !important;
    text-decoration: none;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-link:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(3, 66, 139, 0.3);
}

.btn-link.btn-download {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
}

.btn-link.btn-download:hover {
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
}

@media (max-width: 768px) {
    .info-setiap-saat-table {
        font-size: 13px;
    }

    .info-setiap-saat-table td {
        padding: 12px;
    }

    .info-setiap-saat-table td.indent {
        padding-left: 24px;
    }

    .btn-link {
        padding: 5px 16px;
        font-size: 12px;
    }
}
</style>

@endsection

