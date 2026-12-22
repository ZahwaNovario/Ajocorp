<?php

namespace App\Application\Handlers;

use App\Application\Contracts\ProjectRepository;
use App\Application\Contracts\ServiceRepository;
use App\Application\Queries\ListProjectsQuery;
use App\Domain\Contracts\SiteSettingReader;
use App\Domain\ValueObjects\Slug;

final readonly class ListProjectsHandler
{
    public function __construct(
        private SiteSettingReader $settings,
        private ServiceRepository $services,
        private ProjectRepository $projects,
    ) {}

    /**
     * @return array{
     *     settings: array<string, string>,
     *     services: \Illuminate\Database\Eloquent\Collection<int, \App\Models\Service>,
     *     projects: \Illuminate\Database\Eloquent\Collection<int, \App\Models\Project>,
     *     activeServiceSlug: ?string
     * }
     */
    public function handle(ListProjectsQuery $query): array
    {
        $validatedSlug = null;

        if (is_string($query->serviceSlug) && Slug::isValid($query->serviceSlug)) {
            $validatedSlug = Slug::fromString($query->serviceSlug)->value;
        }

        return [
            'settings' => $this->settings->allMap(),
            'services' => $this->services->activeOrdered(),
            'projects' => $this->projects->publicCatalog($validatedSlug),
            'activeServiceSlug' => $validatedSlug,
        ];
    }
}
