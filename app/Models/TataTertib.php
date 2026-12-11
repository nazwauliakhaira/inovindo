<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TataTertib extends Model
{
    protected $fillable = [
        'judul',
        'kategori',
        'deskripsi',
        'poin_poin',
        'icon',
        'urutan',
        'is_aktif',
    ];

    protected $casts = [
        'is_aktif' => 'boolean',
        'urutan' => 'integer',
    ];

    /**
     * Mengambil poin-poin sebagai array jika dipisah baris baru
     */
    public function getPoinListAttribute(): array
    {
        if (empty($this->poin_poin)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode("\n", str_replace("\r", "", $this->poin_poin)))));
    }
}
