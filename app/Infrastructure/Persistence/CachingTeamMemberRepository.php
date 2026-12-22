<?php

namespace App\Infrastructure\Persistence;

use App\Application\Contracts\TeamMemberRepository;
use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

final readonly class CachingTeamMemberRepository implements TeamMemberRepository
{
    public function ordered(): Collection
    {
        /** @var list<array<string, mixed>> $rows */
        $rows = Cache::remember(
            TeamMember::ORDERED_CACHE_KEY,
            3600,
            static fn (): array => TeamMember::query()
                ->ordered()
                ->get()
                ->map(static fn (TeamMember $member): array => $member->getAttributes())
                ->all(),
        );

        /** @var Collection<int, TeamMember> $hydrated */
        $hydrated = TeamMember::hydrate($rows);

        return $hydrated;
    }
}
