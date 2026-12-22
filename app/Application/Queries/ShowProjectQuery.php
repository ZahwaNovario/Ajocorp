<?php

namespace App\Application\Queries;

use App\Models\Project;

final readonly class ShowProjectQuery
{
    public function __construct(
        public Project $project,
    ) {}
}
