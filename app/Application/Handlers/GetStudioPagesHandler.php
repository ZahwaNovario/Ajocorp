<?php

namespace App\Application\Handlers;

use App\Application\Contracts\ProjectRepository;
use App\Application\Contracts\ServiceRepository;
use App\Application\Contracts\TeamMemberRepository;
use App\Domain\Contracts\SiteSettingReader;

final readonly class GetStudioPagesHandler
{
    public function __construct(
        private SiteSettingReader $settings,
        private ServiceRepository $services,
        private ProjectRepository $projects,
        private TeamMemberRepository $teamMembers,
    ) {}

    /**
     * Shared shell data for the secondary public pages (services, process, studio):
     * settings, active services, public projects, and the team.
     *
     * @return array{
     *     settings: array<string, string>,
     *     services: \Illuminate\Database\Eloquent\Collection<int, \App\Models\Service>,
     *     projects: \Illuminate\Database\Eloquent\Collection<int, \App\Models\Project>,
     *     teamMembers: \Illuminate\Database\Eloquent\Collection<int, \App\Models\TeamMember>
     * }
     */
    public function handle(): array
    {
        return [
            'settings' => $this->settings->allMap(),
            'services' => $this->services->activeOrdered(),
            'projects' => $this->projects->publicCatalog(),
            'teamMembers' => $this->teamMembers->ordered(),
        ];
    }
}
