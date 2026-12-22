<?php

namespace App\Application\Handlers;

use App\Application\Contracts\ProjectRepository;
use App\Application\Contracts\ServiceRepository;
use App\Application\Contracts\TeamMemberRepository;
use App\Application\Queries\GetHomePageQuery;
use App\Domain\Contracts\SiteSettingReader;

final readonly class GetHomePageHandler
{
    public function __construct(
        private SiteSettingReader $settings,
        private ServiceRepository $services,
        private ProjectRepository $projects,
        private TeamMemberRepository $teamMembers,
    ) {}

    /**
     * @return array{
     *     settings: array<string, string>,
     *     services: \Illuminate\Database\Eloquent\Collection<int, \App\Models\Service>,
     *     featuredProjects: \Illuminate\Database\Eloquent\Collection<int, \App\Models\Project>,
     *     teamMembers: \Illuminate\Database\Eloquent\Collection<int, \App\Models\TeamMember>
     * }
     */
    public function handle(GetHomePageQuery $query): array
    {
        return [
            'settings' => $this->settings->allMap(),
            'services' => $this->services->activeOrdered(),
            'featuredProjects' => $this->projects->featuredPublic($query->featuredLimit),
            'teamMembers' => $this->teamMembers->ordered(),
        ];
    }
}
