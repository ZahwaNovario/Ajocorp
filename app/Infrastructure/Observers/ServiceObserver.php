<?php

namespace App\Infrastructure\Observers;

use App\Models\Service;

class ServiceObserver
{
    public function saved(Service $service): void
    {
        Service::flushCache();
    }

    public function deleted(Service $service): void
    {
        Service::flushCache();
    }
}
