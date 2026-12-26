<?php

namespace App\Application\Queries;

final readonly class ListCatalogQuery
{
    public function __construct(
        public ?string $categorySlug = null,
    ) {}
}
