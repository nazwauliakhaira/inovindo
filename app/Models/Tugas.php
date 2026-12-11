<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $fillable = [
        'user_id',
        'tipe_pengajuan', // mandiri, instruksi_mentor
        'judul_tugas',
        'deskripsi',
        'deadline',
        'dikumpulkan_at',
        'status', // diberikan, dikerjakan, menunggu_review, revisi, selesai
        'link_hasil',
        'berkas_hasil',
        'nilai',
        'catatan_mentor',
        'catatan_revisi',
    ];

    protected $casts = [
        'deadline' => 'datetime',
        'dikumpulkan_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
