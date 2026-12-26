<?php

namespace App\Application\Queries;

use App\Models\CatalogItem;

final readonly class ShowCatalogQuery
{
    public function __construct(
        public CatalogItem $item,
    ) {}
}
