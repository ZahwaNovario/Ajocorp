<?php

namespace App\Application\Contracts;

use App\Models\CatalogCategory;
use Illuminate\Database\Eloquent\Collection;

interface CatalogCategoryRepository
{
    /**
     * Cached list of active catalog categories ordered by sort_order.
     *
     * @return Collection<int, CatalogCategory>
     */
    public function activeOrdered(): Collection;

    public function flushCache(): void;
}
