<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permohonan Informasi Publik</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #03428B 0%, #0066cc 100%);
            color: white;
            padding: 20px;
            border-radius: 8px 8px 0 0;
            text-align: center;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 8px 8px;
        }
        .section {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            border-left: 4px solid #03428B;
        }
        .section-title {
            color: #03428B;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 15px;
            text-transform: uppercase;
        }
        .field {
            margin-bottom: 12px;
        }
        .field-label {
            font-weight: 600;
            color: #555;
            display: inline-block;
            width: 220px;
        }
        .field-value {
            color: #333;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #ddd;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="margin: 0; font-size: 24px;">PERMOHONAN INFORMASI PUBLIK</h1>
        <p style="margin: 10px 0 0 0; font-size: 14px;">PPID Politeknik Negeri Semarang</p>
    </div>

    <div class="content">
        <div class="section" style="background: #d4edda; border-left: 4px solid #28a745;">
            <div class="section-title" style="color: #155724;">✓ Permohonan Berhasil Diterima</div>
            <div class="field">
                <span class="field-label">Nomor Registrasi:</span>
                <span class="field-value" style="font-weight: bold; font-size: 18px; color: #03428B;">{{ $data['nomor_registrasi'] }}</span>
            </div>
            <div class="field">
                <span class="field-label">Tanggal Pengajuan:</span>
                <span class="field-value">{{ now()->format('d F Y, H:i') }} WIB</span>
            </div>
            <p style="margin-top: 15px; padding: 15px; background: white; border-radius: 6px; font-size: 14px; color: #155724;">
                <strong>📌 Simpan nomor registrasi ini!</strong> Anda dapat melacak status permohonan Anda kapan saja melalui:
                <br><a href="{{ url('id/tracking') }}" style="color: #03428B; text-decoration: none; font-weight: bold;">{{ url('id/tracking') }}</a>
            </p>
        </div>

        <div class="section">
            <div class="section-title">A. Rincian Informasi yang Dibutuhkan</div>
            <div class="field">
                <span class="field-label">Rincian Informasi:</span>
                <div class="field-value" style="margin-top: 5px; white-space: pre-wrap;">{{ $data['rincian_informasi'] }}</div>
            </div>
            <div class="field">
                <span class="field-label">Tujuan Penggunaan:</span>
                <div class="field-value" style="margin-top: 5px; white-space: pre-wrap;">{{ $data['tujuan'] }}</div>
            </div>
        </div>

        <div class="section">
            <div class="section-title">B. Data Pemohon</div>
            <div class="field">
                <span class="field-label">Nama Lengkap:</span>
                <span class="field-value">{{ $data['nama'] }}</span>
            </div>
            <div class="field">
                <span class="field-label">Nomor KTP/NIK:</span>
                <span class="field-value">{{ $data['nik'] }}</span>
            </div>
            <div class="field">
                <span class="field-label">Alamat:</span>
                <div class="field-value" style="margin-top: 5px;">{{ $data['alamat'] }}</div>
            </div>
            <div class="field">
                <span class="field-label">Nomor Telepon:</span>
                <span class="field-value">{{ $data['telepon'] }}</span>
            </div>
            @if(!empty($data['email']))
            <div class="field">
                <span class="field-label">Email:</span>
                <span class="field-value">{{ $data['email'] }}</span>
            </div>
            @endif
            @if(!empty($data['nama_lembaga']))
            <div class="field">
                <span class="field-label">Nama Lembaga/Instansi:</span>
                <span class="field-value">{{ $data['nama_lembaga'] }}</span>
            </div>
            @endif
            @if(!empty($data['jabatan_pemohon']))
            <div class="field">
                <span class="field-label">Jabatan:</span>
                <span class="field-value">{{ $data['jabatan_pemohon'] }}</span>
            </div>
            @endif
            <div class="field">
                <span class="field-label">Pengguna Informasi:</span>
                <span class="field-value">{{ ucfirst($data['pengguna_informasi']) }}</span>
            </div>
        </div>

        <div class="section">
            <div class="section-title">C. Detail Permohonan</div>
            <div class="field">
                <span class="field-label">Cara Memperoleh:</span>
                <span class="field-value">{{ ucfirst(str_replace('_', ' ', $data['cara_memperoleh'])) }}</span>
            </div>
            <div class="field">
                <span class="field-label">Format Informasi:</span>
                <span class="field-value">{{ ucfirst($data['format_informasi']) }}</span>
            </div>
        </div>

        <div class="footer">
            <p><strong>Email ini dikirim secara otomatis dari sistem PPID Polines</strong></p>
            <p>Tanggal: {{ now()->format('d F Y, H:i') }} WIB</p>
        </div>
    </div>
</body>
</html>
