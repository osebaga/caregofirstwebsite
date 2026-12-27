<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'group_name'];

    /**
     * Helper utility to quickly pull setting values by key anywhere in the application.
     * Caches result to optimize performance and minimize database query loads.
     */
    public static function get($key, $default = null)
    {
        return Cache::rememberForever("setting.{$key}", function () use ($key, $default) {
            $setting = self::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        });
    }

    /**
     * Helper utility to set or update setting values. Clears cache seamlessly.
     */
    public static function set($key, $value, $group = 'general')
    {
        $setting = self::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group_name' => $group]
        );

        Cache::forget("setting.{$key}");
        return $setting;
    }
}
