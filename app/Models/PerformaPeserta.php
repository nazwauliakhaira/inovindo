<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerformaPeserta extends Model
{
    protected $fillable = [
        'peserta_magang_id',
        'periode',
        'total_hari',
        'total_hadir',
        'total_telat',
        'total_alpha',
        'skor_kehadiran',
        'skor_tugas',
        'skor_evaluasi',
        'skor_ketepatan',
        'skor_total',
        'ranking',
        'nilai',
        'kategori',
        'catatan',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'skor_kehadiran' => 'float',
        'skor_tugas' => 'float',
        'skor_evaluasi' => 'float',
        'skor_ketepatan' => 'float',
        'skor_total' => 'float',
        'ranking' => 'integer',
        'nilai' => 'integer',
    ];

    public function peserta()
    {
        return $this->belongsTo(PesertaMagang::class, 'peserta_magang_id');
    }
}