<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'Custom Web Applications',
                'slug' => 'custom-web-applications',
                'summary' => 'Internal tools and customer portals built around how your team works. No more copying data between spreadsheets.',
                'deliverables' => [
                    'Workflow map before any build',
                    'Role-based access for each team',
                    'Dashboards and printable reports',
                ],
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Company & Community Platforms',
                'slug' => 'company-community-platforms',
                'summary' => 'Company profiles, member directories, and community sites your team can update without a developer.',
                'deliverables' => [
                    'Pages your team edits itself',
                    'Searchable directory or archive',
                    'Inquiry forms with email alerts',
                ],
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Refactoring & Security Hardening',
                'slug' => 'refactoring-security-hardening',
                'summary' => 'Take a slow or risky legacy system and rebuild it in steps, while the old one keeps running.',
                'deliverables' => [
                    'Audit with a risk-ordered fix list',
                    'Rebuild in phases, no big bang',
                    'Automated tests on the critical paths',
                ],
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(
                ['slug' => $service['slug']],
                $service
            );
        }
    }
}
