<?php

namespace App\Infrastructure\Observers;

use App\Models\TeamMember;

class TeamMemberObserver
{
    public function saved(TeamMember $member): void
    {
        TeamMember::flushCache();
    }

    public function deleted(TeamMember $member): void
    {
        TeamMember::flushCache();
    }
}
