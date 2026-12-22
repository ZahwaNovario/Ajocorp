<?php

namespace App\Infrastructure\Persistence;

use App\Application\Contracts\ServiceRepository;
use App\Models\Service;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

final readonly class CachingServiceRepository implements ServiceRepository
{
    public function activeOrdered(): Collection
    {
        /** @var list<array<string, mixed>> $rows */
        $rows = Cache::remember(
            Service::ACTIVE_CACHE_KEY,
            3600,
            static fn (): array => Service::query()
                ->active()
                ->get()
                ->map(static fn (Service $service): array => $service->getAttributes())
                ->all(),
        );

        /** @var Collection<int, Service> $hydrated */
        $hydrated = Service::hydrate($rows);

        return $hydrated;
    }

    public function flushCache(): void
    {
        Service::flushCache();
    }
}
