<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingPageContent extends Model
{
    protected $fillable = [
        'section',
        'key',
        'value',
        'label',
        'tipe',
    ];

    /**
     * Ambil nilai content landing page berdasarkan key
     */
    public static function get(string $key, $default = null)
    {
        $item = static::where('key', $key)->first();
        if (!$item || $item->value === null) {
            return $default;
        }

        if ($item->tipe === 'json') {
            return json_decode($item->value, true) ?: $default;
        }

        return $item->value;
    }

    /**
     * Simpan / Perbarui nilai content landing page
     */
    public static function set(string $key, $value, string $section = 'hero', ?string $label = null, string $tipe = 'text')
    {
        if (is_array($value) || is_object($value)) {
            $value = json_encode($value, JSON_UNESCAPED_UNICODE);
            $tipe = 'json';
        }

        return static::updateOrCreate(
            ['key' => $key],
            [
                'section' => $section,
                'value' => $value,
                'label' => $label ?? $key,
                'tipe' => $tipe,
            ]
        );
    }
}
