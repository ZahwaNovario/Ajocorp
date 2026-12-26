<?php

namespace App\Infrastructure\Observers;

use App\Models\CatalogCategory;

class CatalogCategoryObserver
{
    public function saved(CatalogCategory $category): void
    {
        CatalogCategory::flushCache();
    }

    public function deleted(CatalogCategory $category): void
    {
        CatalogCategory::flushCache();
    }
}
