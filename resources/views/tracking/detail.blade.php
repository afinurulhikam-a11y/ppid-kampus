@extends('layouts.app')

@section('title', 'Detail Permohonan - PPID Polines')

@section('content')

<section class="features">
    <div class="features-container">

        <h2 class="section-title" style="text-align:center; color:#03428B; margin-bottom: 40px;">Detail Permohonan</h2>

        <div class="content-section">
            
            <div class="tracking-detail-container">
                
                <!-- Status Card -->
                <div class="status-card">
                    <div class="status-header">
                        <h3>
                            <i class="fas fa-clipboard-check"></i>
                            Status Permohonan
                        </h3>
                        <span class="status-badge status-{{ $record->status }}">
                            @switch($record->status)
                                @case('pending')
                                    <i class="fas fa-clock"></i> Menunggu
                                    @break
                                @case('diproses')
                                    <i class="fas fa-spinner"></i> Diproses
                                    @break
                                @case('selesai')
                                    <i class="fas fa-check-circle"></i> Selesai
                                    @break
                                @case('ditolak')
                                    <i class="fas fa-times-circle"></i> Ditolak
                                    @break
                            @endswitch
                        </span>
                    </div>
                    
                    <div class="status-info">
                        <div class="info-row">
                            <span class="label">Nomor Registrasi:</span>
                            <span class="value"><strong>{{ $record->nomor_registrasi }}</strong></span>
                        </div>
                        <div class="info-row">
                            <span class="label">Tanggal Pengajuan:</span>
                            <span class="value">{{ $record->created_at->format('d F Y, H:i') }} WIB</span>
                        </div>
                        @if($record->replied_at)
                        <div class="info-row">
                            <span class="label">Tanggal Balasan:</span>
                            <span class="value">{{ $record->replied_at->format('d F Y, H:i') }} WIB</span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Request Info Card -->
                <div class="detail-card">
                    <h4><i class="fas fa-file-alt"></i> Informasi Permohonan</h4>
                    
                    @if($type === 'permintaan')
                        <div class="info-row">
                            <span class="label">Nama Pemohon:</span>
                            <span class="value">{{ $record->nama }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Email:</span>
                            <span class="value">{{ $record->email }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Telepon:</span>
                            <span class="value">{{ $record->telepon }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Rincian Informasi:</span>
                            <span class="value">{{ $record->rincian_informasi }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Tujuan Penggunaan:</span>
                            <span class="value">{{ $record->tujuan }}</span>
                        </div>
                    @else
                        <div class="info-row">
                            <span class="label">Nama Pemohon:</span>
                            <span class="value">{{ $record->nama }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Email:</span>
                            <span class="value">{{ $record->email }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Telepon:</span>
                            <span class="value">{{ $record->telepon }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Nomor Pendaftaran:</span>
                            <span class="value">{{ $record->nomor_pendaftaran }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Tujuan Penggunaan:</span>
                            <span class="value">{{ $record->tujuan_penggunaan }}</span>
                        </div>
                    @endif
                </div>

                <!-- Admin Reply Card -->
                @if($record->admin_reply)
                <div class="reply-card">
                    <h4><i class="fas fa-reply"></i> Balasan dari PPID</h4>
                    <div class="reply-content">
                        {{ $record->admin_reply }}
                    </div>
                </div>
                @else
                <div class="pending-card">
                    <i class="fas fa-hourglass-half"></i>
                    <p>Permohonan Anda sedang diproses oleh tim PPID. Anda akan menerima notifikasi via email ketika ada update.</p>
                </div>
                @endif

                <div class="action-buttons">
                    <a href="{{ url(app()->getLocale() . '/tracking') }}" class="btn-secondary">
                        <i class="fas fa-arrow-left"></i> Lacak Permohonan Lain
                    </a>
                    <a href="{{ url(app()->getLocale()) }}" class="btn-primary">
                        <i class="fas fa-home"></i> Kembali ke Beranda
                    </a>
                </div>

            </div>

        </div>

    </div>
</section>

<style>
.tracking-detail-container {
    max-width: 800px;
    margin: 0 auto;
}

.status-card {
    background: linear-gradient(135deg, #03428B 0%, #0066cc 100%);
    color: white;
    padding: 24px;
    border-radius: 12px;
    margin-bottom: 24px;
    box-shadow: 0 4px 20px rgba(3, 66, 139, 0.2);
}

.status-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.status-header h3 {
    margin: 0;
    font-size: 20px;
}

.status-header h3 i {
    margin-right: 8px;
}

.status-badge {
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.status-badge i {
    font-size: 16px;
}

.status-pending {
    background: #ffc107;
    color: #000;
}

.status-diproses {
    background: #17a2b8;
    color: white;
}

.status-selesai {
    background: #28a745;
    color: white;
}

.status-ditolak {
    background: #dc3545;
    color: white;
}

.status-info {
    background: rgba(255,255,255,0.1);
    padding: 16px;
    border-radius: 8px;
}

.status-info .info-row {
    border-bottom: 1px solid rgba(255,255,255,0.2);
}

.status-info .info-row:last-child {
    border-bottom: none;
}

.status-info .info-row .label {
    color: rgba(255,255,255,0.9);
}

.status-info .info-row .value {
    color: #ffffff;
}

.detail-card, .reply-card {
    background: white;
    padding: 24px;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    margin-bottom: 24px;
}

.detail-card h4, .reply-card h4 {
    color: #03428B;
    margin-bottom: 20px;
    font-size: 18px;
}

.detail-card h4 i, .reply-card h4 i {
    margin-right: 8px;
}

.info-row {
    display: flex;
    padding: 12px 0;
    border-bottom: 1px solid #e9ecef;
}

.info-row:last-child {
    border-bottom: none;
}

.info-row .label {
    flex: 0 0 200px;
    font-weight: 600;
    color: #555;
    font-size: 14px;
}

.info-row .value {
    flex: 1;
    color: #333;
    font-size: 14px;
}

.reply-content {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    border-left: 4px solid #28a745;
    font-size: 14px;
    line-height: 1.8;
    color: #333;
    white-space: pre-wrap;
}

.pending-card {
    background: #fff3cd;
    border: 2px solid #ffc107;
    padding: 24px;
    border-radius: 12px;
    text-align: center;
    margin-bottom: 24px;
}

.pending-card i {
    font-size: 48px;
    color: #ffc107;
    margin-bottom: 16px;
}

.pending-card p {
    margin: 0;
    font-size: 14px;
    color: #856404;
    line-height: 1.6;
}

.action-buttons {
    display: flex;
    gap: 16px;
    justify-content: center;
    margin-top: 32px;
}

.btn-primary, .btn-secondary {
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    font-size: 14px;
}

.btn-primary {
    background: linear-gradient(135deg, #03428B 0%, #0066cc 100%);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(3, 66, 139, 0.3);
}

.btn-secondary {
    background: white;
    color: #03428B;
    border: 2px solid #03428B;
}

.btn-secondary:hover {
    background: #f8f9fa;
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .status-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
    
    .info-row {
        flex-direction: column;
        gap: 4px;
    }
    
    .info-row .label {
        flex: none;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn-primary, .btn-secondary {
        width: 100%;
        justify-content: center;
    }
}
</style>

@endsection
