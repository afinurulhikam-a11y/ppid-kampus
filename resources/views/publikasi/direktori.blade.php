@extends('layouts.app')

@section('content')
<section class="features" style="padding-top: 140px; padding-bottom: 80px;">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Direktori</h1>
        </div>

        <div class="direktori-table-wrapper">
            <table class="direktori-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Informasi</th>
                        <th>Link</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Informasi yang disampaikan kepada publik melalui media elektronik</td>
                        <td><a href="#" class="btn-view">Lihat</a></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Informasi yang disampaikan kepada publik melalui media non-elektronik</td>
                        <td><a href="#" class="btn-view">Lihat</a></td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Daftar usulan dan/atau rancangan serta tahap pembentukan Peraturan Perundang-undangan dan/atau kebijakan yang sedang dalam proses pembuatan</td>
                        <td><a href="https://ppid.polines.ac.id/sites/default/files/WHATSA~1.PDF" class="btn-view" target="_blank">Lihat</a></td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Daftar Peraturan Perundang-undangan dan/atau Kebijakan yang telah disahkan</td>
                        <td><a href="https://peraturan.polines.ac.id/dok" class="btn-view" target="_blank">Lihat</a></td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td>Tata cara pengaduan penyalahgunaan wewenang atau pelanggaran oleh pejabat maupun pihak yang mendapatkan izin atau perjanjian kerja Satuan Kerja</td>
                        <td><a href="https://ppid.polines.ac.id/sites/default/files/TATACA~1_0.PDF" class="btn-view" target="_blank">Lihat</a></td>
                    </tr>
                    <tr>
                        <td>6</td>
                        <td>Bukti Pelaksanaan Penyusunan Daftar Informasi Publik</td>
                        <td><a href="#" class="btn-view">Lihat</a></td>
                    </tr>
                    <tr>
                        <td>7</td>
                        <td>Bukti Pelaksanaan Pelayanan Permohonan Informasi Publik Perorangan</td>
                        <td><a href="#" class="btn-view">Lihat</a></td>
                    </tr>
                    <tr>
                        <td>8</td>
                        <td>Bukti Pelaksanaan Pelayanan Permohonan Informasi Publik Badan Hukum Indonesia</td>
                        <td><a href="#" class="btn-view">Lihat</a></td>
                    </tr>
                    <tr>
                        <td>9</td>
                        <td>Bukti Pelaksanaan Pelayanan Permohonan Informasi Publik Instansi Pemerintah</td>
                        <td><a href="#" class="btn-view">Lihat</a></td>
                    </tr>
                    <tr>
                        <td>10</td>
                        <td>Bukti Pelaksanaan Penanganan Keberatan Atas Permohonan Informasi Publik</td>
                        <td><a href="#" class="btn-view">Lihat</a></td>
                    </tr>
                    <tr>
                        <td>11</td>
                        <td>Bukti Pelaksanaan Fasilitasi Penyelesaian Sengketa Informasi</td>
                        <td><a href="#" class="btn-view">Lihat</a></td>
                    </tr>
                    <tr>
                        <td>12</td>
                        <td>Bukti Pelaksanaan Uji Konsekuensi Informasi yang Dikecualikan</td>
                        <td><a href="#" class="btn-view">Lihat</a></td>
                    </tr>
                </tbody>
            </table>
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
    margin-bottom: 32px;
}

.page-title {
    font-size: 36px;
    font-weight: 700;
    color: #0088CC;
    margin: 0;
}

.direktori-table-wrapper {
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.direktori-table {
    width: 100%;
    border-collapse: collapse;
}

.direktori-table thead {
    background: #1565C0;
}

.direktori-table th {
    padding: 16px;
    text-align: left;
    font-weight: 600;
    font-size: 14px;
    color: white;
    border-bottom: 2px solid #e0e0e0;
}

.direktori-table th:first-child {
    width: 60px;
    text-align: center;
}

.direktori-table th:nth-child(3) {
    width: 120px;
    text-align: center;
}

.direktori-table tbody tr {
    border-bottom: 1px solid #e0e0e0;
}

.direktori-table tbody tr:last-child {
    border-bottom: none;
}

.direktori-table tbody tr:hover {
    background: #f9f9f9;
}

.direktori-table td {
    padding: 16px;
    font-size: 14px;
    color: #333;
    vertical-align: top;
}

.direktori-table td:first-child {
    text-align: center;
    font-weight: 600;
}

.direktori-table td:nth-child(3) {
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

    .direktori-table-wrapper {
        overflow-x: auto;
    }

    .direktori-table {
        min-width: 700px;
    }

    .direktori-table th,
    .direktori-table td {
        padding: 12px 8px;
        font-size: 13px;
    }
}
</style>
@endsection
