<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'key', 'value',
    ];

    protected static ?array $runtimeCache = null;

    public static function getAllSettings(): array
    {
        if (static::$runtimeCache !== null) {
            return static::$runtimeCache;
        }

        static::$runtimeCache = Cache::remember('all_settings_map_v1', 3600, function () {
            try {
                return static::pluck('value', 'key')->toArray();
            } catch (\Throwable $e) {
                return [];
            }
        });

        return static::$runtimeCache ?? [];
    }

    public static function get(string $key, $default = null)
    {
        $all = static::getAllSettings();
        if (array_key_exists($key, $all)) {
            return $all[$key] !== null ? $all[$key] : $default;
        }
        return $default;
    }

    public static function clearRuntimeCache(): void
    {
        static::$runtimeCache = null;
        Cache::forget('all_settings_map_v1');
    }

    public static function set(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        static::$runtimeCache = null;
        Cache::forget('all_settings_map_v1');
        Cache::forget("setting_{$key}");
    }
}
