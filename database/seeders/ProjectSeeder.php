<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Ajocorp Homebase & Portfolio',
                'slug' => 'ajocorp-homebase',
                'client_name' => 'Internal / Ajocorp',
                'summary' => 'Official studio homebase, service catalog, and client inquiry system built with Laravel and Tailwind CSS v4.',
                'challenge' => 'Establish a fast, dark technical-editorial web presence without bloated templates or unverified claims.',
                'solution' => 'Engineered a modular Laravel architecture with database-backed copy, service definitions, and structured client inquiry handling.',
                'tech_stack' => ['Laravel', 'Tailwind CSS v4', 'Vite', 'MySQL'],
                'live_url' => null,
                'repo_url' => null,
                'thumbnail_path' => null,
                'status' => 'in_progress',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => '[REAL DATA] Client Web Platform Case Study',
                'slug' => 'case-study-slot-01',
                'client_name' => 'Coming soon',
                'summary' => 'Placeholder entry reserved for verified client project documentation, architecture notes, and deployment outcomes.',
                'challenge' => '[REAL DATA] Problem scope and technical constraints will be added upon client release approval.',
                'solution' => '[REAL DATA] System architecture, stack decisions, and deliverables summary.',
                'tech_stack' => ['Laravel', 'PHP', 'MySQL'],
                'live_url' => null,
                'repo_url' => null,
                'thumbnail_path' => null,
                'status' => 'coming_soon',
                'is_featured' => true,
                'sort_order' => 2,
            ],
        ];

        foreach ($projects as $project) {
            Project::query()->updateOrCreate(
                ['slug' => $project['slug']],
                $project
            );
        }
    }
}
