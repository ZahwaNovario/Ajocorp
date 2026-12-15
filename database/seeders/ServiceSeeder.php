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
                'title' => 'Custom Web Application Development',
                'slug' => 'custom-web-applications',
                'summary' => 'End-to-end Laravel web applications tailored to specific operational workflows, internal dashboards, and member portals.',
                'deliverables' => [
                    'Relational database schema & migrations',
                    'Role-based access control & authentication',
                    'Responsive Blade / Tailwind CSS interface',
                ],
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Company & Community Homebase Platforms',
                'slug' => 'company-community-platforms',
                'summary' => 'Database-driven company profiles, portfolio hubs, and community platforms built for straightforward content updates.',
                'deliverables' => [
                    'Structured content & portfolio management',
                    'Accessible, fast-loading frontend views',
                    'SEO metadata & production deployment setup',
                ],
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'System Refactoring & Security Hardening',
                'slug' => 'refactoring-security-hardening',
                'summary' => 'Auditing legacy PHP/Laravel codebases, eliminating fragile logic, and hardening validation and authorization boundaries.',
                'deliverables' => [
                    'Codebase audit & vulnerability remediation',
                    'Form request validation & policy enforcement',
                    'Automated feature test coverage',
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
