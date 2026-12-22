<?php

namespace App\Infrastructure\Persistence;

use App\Application\Contracts\ProjectRepository;
use App\Domain\Specifications\ProjectVisibilitySpecification;
use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;

final readonly class EloquentProjectRepository implements ProjectRepository
{
    public function __construct(
        private ProjectVisibilitySpecification $visibility,
    ) {}

    public function featuredPublic(int $limit = 6): Collection
    {
        return Project::query()
            ->publiclyVisible()
            ->featured()
            ->with([
                'services:id,title,slug',
                'teamMembers:id,name,role,avatar_path',
            ])
            ->ordered()
            ->limit($limit)
            ->get();
    }

    public function publicCatalog(?string $serviceSlug = null): Collection
    {
        $query = Project::query()
            ->publiclyVisible()
            ->with([
                'services:id,title,slug',
                'teamMembers:id,name,role,avatar_path',
            ])
            ->ordered();

        if ($serviceSlug !== null) {
            $query->whereHas('services', static function ($relation) use ($serviceSlug): void {
                $relation->where('services.slug', $serviceSlug)
                    ->where('services.is_active', true);
            });
        }

        return $query->get();
    }

    public function loadDetailRelations(Project $project): Project
    {
        if (! $this->visibility->isSatisfiedByStatus($project->status)) {
            return $project;
        }

        $project->load([
            'services:id,title,slug,summary',
            'teamMembers:id,name,role,bio,avatar_path,github_url,linkedin_url',
        ]);

        return $project;
    }
}
