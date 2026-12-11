<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $fillable = [
        'peserta_magang_id',
        'ruangan_id',
        'tanggal',
        'jam_masuk',
        'jam_keluar',
        'latitude',
        'longitude',
        'jarak_meter',
        'status',
        'lokasi',
        'keterangan',
        'alasan_pulang_cepat',
        'is_pulang_cepat',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'latitude' => 'float',
        'longitude' => 'float',
        'jarak_meter' => 'float',
    ];

    public function peserta()
    {
        return $this->belongsTo(PesertaMagang::class, 'peserta_magang_id');
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class);
    }

    public function isWithinRadius(): bool
    {
        if (!$this->ruangan || !$this->jarak_meter) {
            return true;
        }
        $radius = $this->ruangan->radius_meter ?? 100;
        return $this->jarak_meter <= $radius;
    }
}