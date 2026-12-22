<?php

namespace App\Application\Handlers;

use App\Application\Contracts\ProjectRepository;
use App\Application\Queries\ShowProjectQuery;
use App\Domain\Contracts\SiteSettingReader;
use App\Domain\Specifications\ProjectVisibilitySpecification;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

final readonly class ShowProjectHandler
{
    public function __construct(
        private SiteSettingReader $settings,
        private ProjectRepository $projects,
        private ProjectVisibilitySpecification $visibility,
    ) {}

    /**
     * @return array{
     *     settings: array<string, string>,
     *     project: \App\Models\Project
     * }
     *
     * @throws HttpException
     */
    public function handle(ShowProjectQuery $query): array
    {
        if (! $this->visibility->isSatisfiedByStatus($query->project->status)) {
            throw new HttpException(Response::HTTP_NOT_FOUND);
        }

        return [
            'settings' => $this->settings->allMap(),
            'project' => $this->projects->loadDetailRelations($query->project),
        ];
    }
}
