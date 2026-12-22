<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Contracts\SiteSettingReader;
use App\Models\SiteSetting;

final class CachingSiteSettingRepository implements SiteSettingReader
{
    public function allMap(): array
    {
        return SiteSetting::cachedMap();
    }

    public function get(string $key, ?string $default = null): ?string
    {
        return SiteSetting::getValue($key, $default);
    }

    public function group(string $group): array
    {
        return SiteSetting::groupValues($group);
    }

    public function flushCache(): void
    {
        SiteSetting::flushCache();
    }
}
