<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyKepuasan extends Model
{
    protected $fillable = [
        'nama',
        'email',
        'instansi',
        'jenis_layanan',
        'akses_informasi',
        'kecepatan_pelayanan',
        'kejelasan_informasi',
        'sikap_petugas',
        'prosedur_pelayanan',
        'sarana_prasarana',
        'saran',
        'kritik',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Calculate average rating
    public function getAverageRatingAttribute()
    {
        return round((
            $this->akses_informasi +
            $this->kecepatan_pelayanan +
            $this->kejelasan_informasi +
            $this->sikap_petugas +
            $this->prosedur_pelayanan +
            $this->sarana_prasarana
        ) / 6, 2);
    }
}
