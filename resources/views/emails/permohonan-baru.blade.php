<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $jenis }} Baru</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 700px; margin: 0 auto; padding: 20px;">

    <div style="background: #03428B; color: white; padding: 20px; border-radius: 8px 8px 0 0;">
        <h1 style="margin: 0; font-size: 20px;">{{ strtoupper($jenis) }} BARU</h1>
        <p style="margin: 8px 0 0 0; font-size: 14px;">PPID Politeknik Negeri Semarang</p>
    </div>

    <div style="background: #f8f9fa; border: 1px solid #ddd; border-top: none; border-radius: 0 0 8px 8px; padding: 24px;">

        <p style="margin-top: 0;">
            Nomor registrasi:
            <strong style="font-size: 18px; color: #03428B;">{{ $nomorRegistrasi }}</strong>
        </p>

        <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 6px;">
            @foreach($rincian as $label => $nilai)
            <tr>
                <td style="padding: 10px 14px; border-bottom: 1px solid #eee; font-weight: 600; color: #555; width: 40%; vertical-align: top;">{{ $label }}</td>
                <td style="padding: 10px 14px; border-bottom: 1px solid #eee; white-space: pre-wrap;">{{ $nilai !== null && $nilai !== '' ? $nilai : '-' }}</td>
            </tr>
            @endforeach
        </table>

        <p style="margin-bottom: 0;">
            <a href="{{ url('/admin') }}" style="display: inline-block; margin-top: 20px; background: #F8C300; color: #03428B; padding: 12px 20px; border-radius: 6px; text-decoration: none; font-weight: bold;">
                Buka Panel Admin
            </a>
        </p>

        <p style="color: #666; font-size: 12px; margin-bottom: 0;">
            Email ini dikirim otomatis oleh sistem PPID Polines pada {{ now()->format('d F Y, H:i') }} WIB.
        </p>
    </div>

</body>
</html>
