<?php

namespace App\Application\Contracts;

use App\Models\CatalogItem;
use Illuminate\Database\Eloquent\Collection;

interface CatalogItemRepository
{
    /**
     * Public catalog items, optionally filtered by active category slug.
     *
     * @return Collection<int, CatalogItem>
     */
    public function publicCatalog(?string $categorySlug = null): Collection;

    /**
     * Public items in the same category as the given item.
     *
     * @return Collection<int, CatalogItem>
     */
    public function relatedPublic(CatalogItem $item, int $limit = 3): Collection;

    /**
     * Eager-load detail view relations on a single catalog item.
     */
    public function loadDetailRelations(CatalogItem $item): CatalogItem;
}
