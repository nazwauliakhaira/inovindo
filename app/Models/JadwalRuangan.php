<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalRuangan extends Model
{
    protected $table = 'jadwal_ruangans';

    protected $fillable = [
        'ruangan_id',
        'user_id',
        'judul_kegiatan',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'penanggung_jawab',
        'keterangan',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Hitung status otomatis: 'selesai' (telah lewat/berakhir), 'berlangsung', 'hari_ini', atau 'terjadwal'
     */
    public function getStatusKegiatanAttribute()
    {
        $now = \Carbon\Carbon::now('Asia/Jakarta');
        $tanggalStr = $this->tanggal ? $this->tanggal->format('Y-m-d') : null;
        $todayStr = $now->format('Y-m-d');
        $jamNowStr = $now->format('H:i:s');

        $jamMulai = $this->jam_mulai ? substr($this->jam_mulai, 0, 5) . ':00' : '00:00:00';
        $jamSelesai = $this->jam_selesai ? substr($this->jam_selesai, 0, 5) . ':00' : '23:59:59';

        if ($tanggalStr < $todayStr || ($tanggalStr === $todayStr && $jamNowStr > $jamSelesai)) {
            return 'selesai';
        }

        if ($tanggalStr === $todayStr && $jamNowStr >= $jamMulai && $jamNowStr <= $jamSelesai) {
            return 'berlangsung';
        }

        if ($tanggalStr === $todayStr && $jamNowStr < $jamMulai) {
            return 'hari_ini';
        }

        return 'terjadwal';
    }

    public function getIsSelesaiAttribute()
    {
        return $this->status_kegiatan === 'selesai';
    }

    public function getIsBerlangsungAttribute()
    {
        return $this->status_kegiatan === 'berlangsung';
    }
}
