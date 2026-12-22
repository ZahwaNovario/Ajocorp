<?php

namespace App\Application\Contracts;

use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Collection;

interface TeamMemberRepository
{
    /**
     * @return Collection<int, TeamMember>
     */
    public function ordered(): Collection;
}
