<?php

namespace App\Application\Queries;

final readonly class GetHomePageQuery
{
    public function __construct(
        public int $featuredLimit = 6,
    ) {}
}
