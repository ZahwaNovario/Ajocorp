<?php

namespace App\Application\Contracts;

use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;

interface ProjectRepository
{
    /**
     * Featured public projects with eager-loaded services and teamMembers.
     *
     * @return Collection<int, Project>
     */
    public function featuredPublic(int $limit = 6): Collection;

    /**
     * All public projects, optionally filtered by active service slug, with eager-loaded relations.
     *
     * @return Collection<int, Project>
     */
    public function publicCatalog(?string $serviceSlug = null): Collection;

    /**
     * Eager-load relational detail view dependencies on a single project.
     */
    public function loadDetailRelations(Project $project): Project;
}
