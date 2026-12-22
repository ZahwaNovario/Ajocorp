<?php

namespace App\Models;

use App\Infrastructure\Observers\SiteSettingObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

#[ObservedBy(SiteSettingObserver::class)]
class SiteSetting extends Model
{
    public const CACHE_KEY = 'ajocorp.site_settings.all.v1';

    protected $fillable = [
        'key',
        'group',
        'value',
    ];

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $settings = static::cachedMap();

        return array_key_exists($key, $settings) ? $settings[$key] : $default;
    }

    /**
     * @return array<string, string>
     */
    public static function groupValues(string $group): array
    {
        return static::query()
            ->where('group', $group)
            ->pluck('value', 'key')
            ->all();
    }

    /**
     * @return array<string, string>
     */
    public static function cachedMap(): array
    {
        return Cache::remember(self::CACHE_KEY, 3600, static function (): array {
            return static::query()
                ->pluck('value', 'key')
                ->all();
        });
    }

    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
