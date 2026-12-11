<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbsensiBriefing extends Model
{
    protected $fillable = [
        'briefing_id',
        'user_id',
        'jenis',
        'tanggal',
        'jam',
        'status',
        'catatan',
        'rencana_kerja',
        'kendala',
        'catatan_mentor',
        'nilai_review',
        'sync_tugas',
        'checklist_tasks',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'nilai_review' => 'integer',
        'sync_tugas' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function briefing()
    {
        return $this->belongsTo(Briefing::class);
    }
}
