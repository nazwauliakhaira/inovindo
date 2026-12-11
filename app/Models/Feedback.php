<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedbacks';

    protected $fillable = [
        'user_id',
        'peserta_magang_id',
        'kategori',
        'subjek',
        'pesan',
        'rating',
        'is_anonim',
        'status',
        'balasan_admin',
        'dibalas_pada',
    ];

    protected $casts = [
        'is_anonim' => 'boolean',
        'rating' => 'integer',
        'dibalas_pada' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function peserta()
    {
        return $this->belongsTo(PesertaMagang::class, 'peserta_magang_id');
    }
}
