<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesertaMagang extends Model
{
    protected $fillable = [
        'user_id',
        'ruangan_id',
        'nama',
        'email',
        'institusi',
        'program',
        'foto',
        'nim',
        'universitas',
        'jurusan',
        'no_hp',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'alamat',
        'alamat_rumah',
        'alamat_kos',
        'provinsi',
        'kota',
        'kota_kabupaten',
        'kecamatan',
        'kode_pos',
        'profesi',
        'tentang_saya',
        'link_cv',
        'portfolio',
        'facebook',
        'instagram',
        'linkedin',
        'nisn_nim_nip',
        'tahun_masuk',
        'periode_mulai',
        'periode_selesai',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'surat_pengantar',
        'transkrip_nilai',
        'berkas_pendukung',
        'divisi_pilihan',
        'status_pengajuan',
        'wawancara_at',
        'catatan_hrd',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'periode_mulai' => 'date',
        'periode_selesai' => 'date',
        'tahun_masuk' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id');
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    public function performa()
    {
        return $this->hasMany(PerformaPeserta::class);
    }

    public function latestPerforma()
    {
        return $this->hasOne(PerformaPeserta::class)->latestOfMany();
    }

    public function getNamaAttribute($value)
    {
        return $value ?: ($this->user->name ?? 'Peserta Magang');
    }

    public function getEmailAttribute($value)
    {
        return $value ?: ($this->user->email ?? '');
    }

    public function getInstitusiAttribute($value)
    {
        return $value ?: ($this->universitas ?: 'Inovindo Academy');
    }

    public function getProgramAttribute($value)
    {
        return $value ?: ($this->jurusan ?: 'Web Development');
    }

    public function getNoTelpAttribute($value)
    {
        return $this->attributes['no_hp'] ?? $value;
    }

    public function setNoTelpAttribute($value)
    {
        $this->attributes['no_hp'] = $value;
    }

    public function getAlamatRumahAttribute($value)
    {
        return $value ?: ($this->attributes['alamat'] ?? null);
    }

    public function getKotaKabupatenAttribute($value)
    {
        return $value ?: ($this->attributes['kota'] ?? null);
    }

    public function getCvPortfolioAttribute($value)
    {
        return $this->attributes['link_cv'] ?? ($this->attributes['portfolio'] ?? $value);
    }

    public function setCvPortfolioAttribute($value)
    {
        $this->attributes['link_cv'] = $value;
        $this->attributes['portfolio'] = $value;
    }
}
