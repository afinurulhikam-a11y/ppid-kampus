<?php

namespace App\Models;

use App\Models\Concerns\GeneratesNomorRegistrasi;
use Illuminate\Database\Eloquent\Model;

class PermintaanInformasi extends Model
{
    use GeneratesNomorRegistrasi;

    protected $table = 'permintaan_informasi';

    protected static string $nomorRegistrasiPrefix = 'REQ';

    protected $fillable = [
        'nomor_registrasi',
        'rincian_informasi',
        'tujuan',
        'nama',
        'nik',
        'alamat',
        'telepon',
        'email',
        'nama_lembaga',
        'jabatan_pemohon',
        'pengguna_informasi',
        'cara_memperoleh',
        'format_informasi',
        'status',
        'catatan_admin',
        'admin_reply',
        'replied_at',
    ];

    protected $casts = [
        // NIK dienkripsi saat disimpan dan dibuka kembali saat dibaca. Karena
        // hasil enkripsi selalu berbeda, kolom ini tidak bisa dicari atau
        // difilter lewat query - jangan menambahkannya sebagai kolom
        // searchable di panel admin.
        'nik' => 'encrypted',
        'replied_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        // Auto-fill replied_at when admin_reply is filled
        static::saving(function ($model) {
            if ($model->isDirty('admin_reply') && !empty($model->admin_reply) && empty($model->replied_at)) {
                $model->replied_at = now();
            }
        });
    }
}
