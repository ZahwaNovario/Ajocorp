<?php

namespace App\Infrastructure\Observers;

use App\Models\SiteSetting;

class SiteSettingObserver
{
    public function saved(SiteSetting $setting): void
    {
        SiteSetting::flushCache();
    }

    public function deleted(SiteSetting $setting): void
    {
        SiteSetting::flushCache();
    }
}
