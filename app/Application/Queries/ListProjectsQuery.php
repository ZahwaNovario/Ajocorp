<?php

namespace App\Application\Queries;

final readonly class ListProjectsQuery
{
    public function __construct(
        public ?string $serviceSlug = null,
    ) {}
}
