@extends('layouts.app')

@section('content')
<section class="features" style="padding-top: 140px; padding-bottom: 80px;">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">REGULASI</h1>
        </div>

        <!-- Regulasi Keterbukaan Informasi Publik -->
        <div class="regulation-section">
            <h2 class="section-title">Regulasi Keterbukaan Informasi Publik</h2>
            <div class="subtitle-wrapper">
                <p class="section-subtitle">Dasar Hukum Layanan Informasi Publik di Lingkungan Politeknik Negeri Semarang</p>
            </div>
            
            <div class="regulation-table-wrapper">
                <table class="regulation-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Sinopsis</th>
                            <th>Dokumen</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Keputusan Direktur Politeknik Negeri Semarang Nomor: 144/PL4.7.2/SK/2021</td>
                            <td>Penetapan Standar Pelayanan pada Politeknik Negeri Semarang</td>
                            <td><a href="https://ppid.polines.ac.id/sites/default/files/SPP%20Polines%202021%20%281%29.pdf" class="btn-view">Lihat</a></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Keputusan Direktur Politeknik Negeri Semarang Nomor: 0213/PL4.7.2/SK/2022</td>
                            <td>Tentang Pengangkatan Tim Pejabat Pengelola Informasi dan Dokumentasi (PPID) di Lingkungan Politeknik Negeri Semarang</td>
                            <td><a href="https://ppid.polines.ac.id/sites/default/files/Keputusan%20Direktur%20Politeknik%20Negeri%20Semarang%20Pengangkatan%20Tim%20Pejabat%20Pengelola%20Informasi%20%26%20Dokumentasi%20%28PPID%29.pdf" class="btn-view">Lihat</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Standard Operating Procedure -->
        <div class="regulation-section">
            <h2 class="section-title"><em>Standard Operating Procedure</em> (SOP) PPID Politeknik Negeri Semarang</h2>
            
            <div class="regulation-table-wrapper">
                <table class="regulation-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Sinopsis</th>
                            <th>Dokumen</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>SOP Penyusunan Daftar Informasi Publik</td>
                            <td>Prosedur Operasional Standar Penyusunan Daftar Informasi Publik</td>
                            <td><a href="https://ppid.polines.ac.id/sites/default/files/7.SOP%20Daftar%20Informasi%20Publik%20-oke.pdf" class="btn-view">Lihat</a></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>SOP Pelayanan Permohonan Informasi Publik</td>
                            <td>Prosedur Operasional Standar Pelayanan Permohonan Informasi Publik</td>
                            <td><a href="https://ppid.polines.ac.id/sites/default/files/3.Permohonan%20Pelayanan%20Informasi%20Publik%20oke.pdf" class="btn-view">Lihat</a></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>SOP Uji Konsekuensi Informasi Publik</td>
                            <td>Prosedur Operasional Standar Uji Konsekuensi Informasi Publik</td>
                            <td><a href="https://ppid.polines.ac.id/sites/default/files/6.%20Uji%20KOnsekuensi%20Informasi%20Publik%20-%20oke.pdf" class="btn-view">Lihat</a></td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>SOP Fasilitas Keberatan Informasi Publik</td>
                            <td>Prosedur Operasional Standar Fasilitas Keberatan Informasi Publik</td>
                            <td><a href="https://ppid.polines.ac.id/sites/default/files/2.Keberatan%20Informasi%20oke.pdf" class="btn-view">Lihat</a></td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td>SOP Fasilitasi Penyelesaian Sengketa Informasi Publik</td>
                            <td>Prosedur Operasional Standar Fasilitasi Penyelesaian Sengketa Informasi Publik</td>
                            <td><a href="https://ppid.polines.ac.id/sites/default/files/2.Keberatan%20Informasi%20oke.pdf" class="btn-view">Lihat</a></td>
                        </tr>
                        <tr>
                            <td>6</td>
                            <td>SOP Pendokumentasian Informasi Publik dan-atau Informasi yang Dikecualikan</td>
                            <td>Prosedur Operasional Standar Pendokumentasian Informasi Publik dan-atau Informasi yang Dikecualikan</td>
                            <td><a href="https://ppid.polines.ac.id/sites/default/files/1SOPHU~1.PDF" class="btn-view">Lihat</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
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
    margin-bottom: 48px;
}

.page-title {
    font-size: 36px;
    font-weight: 700;
    color: #0088CC;
    margin: 0;
    text-align: center;
}

.regulation-section {
    margin-bottom: 64px;
}

.section-title {
    font-size: 20px;
    font-weight: 700;
    color: #333;
    margin-bottom: 8px;
    padding-bottom: 8px;
    border-bottom: 2px solid #e0e0e0;
}

.subtitle-wrapper {
    text-align: center;
    width: 100%;
    margin: 16px 0 24px 0;
}

.section-subtitle {
    font-size: 14px;
    font-weight: 700;
    color: #333;
    margin: 0;
    display: inline-block;
}

.regulation-table-wrapper {
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.regulation-table {
    width: 100%;
    border-collapse: collapse;
}

.regulation-table thead {
    background: #1565C0;
}

.regulation-table th {
    padding: 16px;
    text-align: left;
    font-weight: 600;
    font-size: 14px;
    color: white;
    border-bottom: 2px solid #e0e0e0;
}

.regulation-table th:first-child {
    width: 60px;
    text-align: center;
}

.regulation-table th:nth-child(4) {
    width: 120px;
    text-align: center;
}

.regulation-table tbody tr {
    border-bottom: 1px solid #e0e0e0;
}

.regulation-table tbody tr:last-child {
    border-bottom: none;
}

.regulation-table tbody tr:hover {
    background: #f9f9f9;
}

.regulation-table td {
    padding: 16px;
    font-size: 14px;
    color: #333;
    vertical-align: top;
}

.regulation-table td:first-child {
    text-align: center;
    font-weight: 600;
}

.regulation-table td:nth-child(4) {
    text-align: center;
}

.btn-view {
    display: inline-block;
    padding: 8px 20px;
    background: #0088CC;
    color: white;
    text-decoration: none;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 500;
    transition: background 0.3s ease;
}

.btn-view:hover {
    background: #006699;
}

@media (max-width: 768px) {
    .page-title {
        font-size: 28px;
    }

    .section-title {
        font-size: 18px;
    }

    .section-subtitle {
        font-size: 13px;
    }

    .regulation-table-wrapper {
        overflow-x: auto;
    }

    .regulation-table {
        min-width: 700px;
    }

    .regulation-table th,
    .regulation-table td {
        padding: 12px 8px;
        font-size: 13px;
    }
}
</style>
@endsection
