<?php

namespace App\Models;

use App\Models\Concerns\GeneratesNomorRegistrasi;
use Illuminate\Database\Eloquent\Model;

class KeberatanInformasi extends Model
{
    use GeneratesNomorRegistrasi;

    protected $table = 'keberatan_informasi';

    protected static string $nomorRegistrasiPrefix = 'OBJ';

    protected $fillable = [
        'nomor_registrasi',
        'nomor_pendaftaran',
        'tujuan_penggunaan',
        'nama',
        'alamat',
        'pekerjaan',
        'telepon',
        'email',
        'nama_kuasa',
        'alamat_kuasa',
        'telepon_kuasa',
        'alasan',
        'tanggal_tanggapan',
        'status',
        'catatan_admin',
        'admin_reply',
        'replied_at',
    ];

    protected $casts = [
        'alasan' => 'array',
        'tanggal_tanggapan' => 'datetime',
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
