<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $fillable = [
        'key',
        'value',
        'tipe',
        'label',
        'keterangan',
    ];

    /**
     * Dapatkan nilai pengaturan berdasarkan key
     */
    public static function get(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        if (!$setting || $setting->value === null) {
            return $default;
        }

        if ($setting->tipe === 'json') {
            return json_decode($setting->value, true) ?: $default;
        }

        if ($setting->tipe === 'number') {
            return is_numeric($setting->value) ? (float) $setting->value : $default;
        }

        return $setting->value;
    }

    /**
     * Simpan / Perbarui nilai pengaturan
     */
    public static function set(string $key, $value, ?string $label = null, string $tipe = 'text', ?string $keterangan = null)
    {
        if (is_array($value) || is_object($value)) {
            $value = json_encode($value, JSON_UNESCAPED_UNICODE);
            $tipe = 'json';
        }

        return static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'label' => $label ?? $key,
                'tipe' => $tipe,
                'keterangan' => $keterangan,
            ]
        );
    }
}
