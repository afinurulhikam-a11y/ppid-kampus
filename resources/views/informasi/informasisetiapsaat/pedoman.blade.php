@extends('layouts.app')

@section('title', 'Pedoman Pengelolaan Organisasi, Administrasi, Personil dan Keuangan - PPID Polines')

@section('content')

<section class="features">
    <div class="features-container">

        <h2 class="section-title" style="text-align:center; color:#03428B; margin-bottom: 40px;">Pedoman pengelolaan Organisasi, Administrasi, Personil dan Keuangan</h2>

        <div class="content-section">
            <div class="table-responsive" style="max-width: 900px; margin: 0 auto;">
                <table class="pedoman-table">
                    <thead>
                        <tr>
                            <th style="width: 80px;">No</th>
                            <th>Judul</th>
                            <th style="width: 150px;">Dokumen</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center">1</td>
                            <td>Struktur Organisasi dan Tugas Pokok serta Fungsi Polines</td>
                            <td class="text-center">
                                <a href="https://ppid.polines.ac.id/sites/default/files/SK%20No%200502%20-%202023%20Penetapan%20Struktur%20Organisasi%20%26%20Tupoksi%20POLITEKNIK%20NEGERI%20SEMARANG_1.pdf" class="btn-link">Lihat</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center">2</td>
                            <td>Pengelolaan Sumber Daya Manusia Polines</td>
                            <td class="text-center">
                                <a href="https://ppid.polines.ac.id/sites/default/files/SK%20No%201275%20-%202015%20Pedoman%20Pengelolaan%20SDM.pdf" class="btn-link">Lihat</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center">3</td>
                            <td>Standar Operasi Prosedur Pengelolaan Keuangan BLU</td>
                            <td class="text-center">
                                <a href="https://ppid.polines.ac.id/sites/default/files/SOP%20KEUANGAN%20BLU%20POLINES%20FINAL-1.pdf" class="btn-link">Lihat</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center">4</td>
                            <td>Pemberian Kompensasi Jasa Atas Layanan pada Unit Layanan Terpadu (ULT) Polines</td>
                            <td class="text-center">
                                <a href="https://ppid.polines.ac.id/sites/default/files/SK%20No%200011E%20Pedoman%20Pemberian%20Kompensasi%20Jasa%20atas%20Layanan%20ULT.pdf" class="btn-link">Lihat</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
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
.pedoman-table {
    width: 100%;
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    border-collapse: collapse;
}

.pedoman-table thead th {
    background: linear-gradient(135deg, #03428B 0%, #0066cc 100%);
    color: white;
    padding: 18px;
    font-size: 15px;
    font-weight: 600;
    text-align: center;
    border: none;
}

.pedoman-table tbody tr {
    border-bottom: 1px solid #e9ecef;
    transition: all 0.2s ease;
}

.pedoman-table tbody tr:hover {
    background-color: #f8f9ff;
}

.pedoman-table tbody tr:last-child {
    border-bottom: none;
}

.pedoman-table td {
    padding: 16px;
    font-size: 14px;
    color: #333;
    vertical-align: middle;
}

.pedoman-table td.text-center {
    text-align: center;
}

.btn-link {
    display: inline-block;
    padding: 8px 24px;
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

.btn-back {
    display: inline-block;
    padding: 12px 28px;
    background: #6c757d;
    color: white !important;
    text-decoration: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-back:hover {
    background: #5a6268;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
}

.btn-back i {
    margin-right: 8px;
}

@media (max-width: 768px) {
    .pedoman-table {
        font-size: 13px;
    }

    .pedoman-table td {
        padding: 12px;
    }

    .btn-link {
        padding: 6px 18px;
        font-size: 12px;
    }
}
</style>

@endsection

