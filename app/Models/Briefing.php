<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Briefing extends Model
{
    protected $fillable = [
        'jenis',
        'topik',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'pemateri',
        'ruangan_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class);
    }

    public function absensi()
    {
        return $this->hasMany(
            AbsensiBriefing::class
        );
    }
}