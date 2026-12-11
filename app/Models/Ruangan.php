<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    protected $fillable = [
        'nama_ruangan',
        'lokasi',
        'deskripsi',
        'latitude',
        'longitude',
        'radius_meter',
        'kapasitas',
        'fasilitas',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'radius_meter' => 'integer',
        'kapasitas' => 'integer',
    ];

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    public function pesertaMagangs()
    {
        return $this->hasMany(PesertaMagang::class, 'ruangan_id');
    }

    public function pesertaMagangsAktif()
    {
        return $this->hasMany(PesertaMagang::class, 'ruangan_id')->where('status', 'aktif');
    }

    public function briefings()
    {
        return $this->hasMany(Briefing::class);
    }

    public function jadwals()
    {
        return $this->hasMany(JadwalRuangan::class);
    }
}
