<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $guarded = [];

    protected static $cachedSettings = null;

    protected static function booted(): void
    {
        static::saved(fn () => self::clearCache());
        static::deleted(fn () => self::clearCache());
    }

    public static function clearCache(): void
    {
        self::$cachedSettings = null;
        \Illuminate\Support\Facades\Cache::forget('site_settings');
    }

    /**
     * Retrieve a setting by its key with request-level caching.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get($key, $default = null)
    {
        if (self::$cachedSettings === null) {
            self::$cachedSettings = \Illuminate\Support\Facades\Cache::remember('site_settings', 3600, function() {
                return self::pluck('value', 'key')->all();
            });
        }
        return self::$cachedSettings[$key] ?? $default;
    }
}
