<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value', 'group', 'label'];

    /**
     * Ambil satu value setting berdasarkan key, dengan cache.
     */
    public static function get(string $key, $default = null)
    {
        $settings = Cache::rememberForever('site_settings', function () {
            return static::all()->pluck('value', 'key');
        });

        return $settings[$key] ?? $default;
    }

    /**
     * Ambil semua setting dalam 1 grup, dikembalikan sebagai key => value.
     */
    public static function getGroup(string $group): array
    {
        return static::where('group', $group)->pluck('value', 'key')->toArray();
    }

    /**
     * Simpan / update banyak setting sekaligus. Contoh:
     * SiteSetting::updateMany(['hero_title' => 'Judul baru', 'hero_subtitle' => '...']);
     */
    public static function updateMany(array $data): void
    {
        foreach ($data as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        Cache::forget('site_settings');
    }

    protected static function booted()
    {
        static::saved(fn () => Cache::forget('site_settings'));
        static::deleted(fn () => Cache::forget('site_settings'));
    }
}
