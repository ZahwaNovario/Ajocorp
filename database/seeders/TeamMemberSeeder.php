<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            [
                'name' => '[REAL DATA] Lead Engineer',
                'role' => 'Full-Stack Web & Security Engineer',
                'bio' => '[REAL DATA] Verified team member profile, technical focus areas, and repository links will be populated here.',
                'avatar_path' => null,
                'github_url' => null,
                'linkedin_url' => null,
                'sort_order' => 1,
            ],
        ];

        foreach ($members as $member) {
            TeamMember::query()->updateOrCreate(
                ['name' => $member['name']],
                $member
            );
        }
    }
}
