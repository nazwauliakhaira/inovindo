<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sertifikat extends Model
{
    protected $fillable = [
        'user_id',
        'nomor_sertifikat',
        'divisi',
        'predikat',
        'keterangan',
        'file_pdf',
        'tanggal_terbit',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
