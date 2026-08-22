@extends('layouts.app')

@section('content')
<section class="features" style="padding-top: 140px; padding-bottom: 80px;">
    <div class="container">
        <div class="info-header">
            <h1 class="info-title">INFORMASI YANG DIKECUALIKAN</h1>
            <p class="info-subtitle">Daftar Informasi Publik yang Dikecualikan beserta dengan Lembar Uji Konsekuensi</p>
        </div>

        <div class="info-table-wrapper">
            <table class="info-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Informasi</th>
                        <th>Tahun</th>
                        <th>Link</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="4" class="empty-state">Belum ada data informasi yang dikecualikan</td>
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

.info-header {
    margin-bottom: 40px;
}

.info-title {
    font-size: 36px;
    font-weight: 700;
    color: #0088CC;
    margin-bottom: 16px;
    text-align: left;
}

.info-subtitle {
    font-size: 16px;
    color: #555;
    margin: 0;
    text-align: left;
}

.info-table-wrapper {
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.info-table {
    width: 100%;
    border-collapse: collapse;
}

.info-table thead {
    background: #2c2c2c;
    color: white;
}

.info-table th {
    padding: 16px;
    text-align: left;
    font-weight: 600;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.info-table th:first-child {
    width: 80px;
    text-align: center;
}

.info-table th:nth-child(3) {
    width: 120px;
    text-align: center;
}

.info-table th:nth-child(4) {
    width: 150px;
    text-align: center;
}

.info-table tbody tr {
    border-bottom: 1px solid #e0e0e0;
}

.info-table tbody tr:last-child {
    border-bottom: none;
}

.info-table tbody tr:hover {
    background: #f8f9fa;
}

.info-table td {
    padding: 16px;
    font-size: 14px;
    color: #333;
}

.info-table td:first-child {
    text-align: center;
    font-weight: 600;
}

.info-table td:nth-child(3) {
    text-align: center;
}

.info-table td:nth-child(4) {
    text-align: center;
}

.info-table .empty-state {
    text-align: center;
    padding: 48px 16px;
    color: #999;
    font-style: italic;
}

.info-table a {
    display: inline-block;
    padding: 6px 16px;
    background: #0088CC;
    color: white;
    text-decoration: none;
    border-radius: 4px;
    font-size: 13px;
    transition: background 0.3s ease;
}

.info-table a:hover {
    background: #006699;
}

@media (max-width: 768px) {
    .info-title {
        font-size: 28px;
    }

    .info-subtitle {
        font-size: 14px;
    }

    .info-table-wrapper {
        overflow-x: auto;
    }

    .info-table {
        min-width: 600px;
    }

    .info-table th,
    .info-table td {
        padding: 12px 8px;
        font-size: 13px;
    }
}
</style>
@endsection
