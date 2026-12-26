<?php

namespace App\Infrastructure\Persistence;

use App\Application\Contracts\CatalogCategoryRepository;
use App\Models\CatalogCategory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

final readonly class CachingCatalogCategoryRepository implements CatalogCategoryRepository
{
    public function activeOrdered(): Collection
    {
        /** @var list<array<string, mixed>> $rows */
        $rows = Cache::remember(
            CatalogCategory::ACTIVE_CACHE_KEY,
            3600,
            static fn (): array => CatalogCategory::query()
                ->active()
                ->get()
                ->map(static fn (CatalogCategory $category): array => $category->getAttributes())
                ->all(),
        );

        /** @var Collection<int, CatalogCategory> $hydrated */
        $hydrated = CatalogCategory::hydrate($rows);

        return $hydrated;
    }

    public function flushCache(): void
    {
        CatalogCategory::flushCache();
    }
}
