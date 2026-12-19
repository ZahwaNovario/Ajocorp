<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key' => 'brand_name',
                'group' => 'identity',
                'value' => 'Ajocorp',
            ],
            [
                'key' => 'hero_eyebrow',
                'group' => 'hero',
                'value' => 'WEB DEVELOPMENT STUDIO / HOMEBASE',
            ],
            [
                'key' => 'hero_headline',
                'group' => 'hero',
                'value' => 'Focused web applications engineered from schema to deployment.',
            ],
            [
                'key' => 'hero_subheadline',
                'group' => 'hero',
                'value' => 'Ajocorp is a small web development team building structured backends, clear interfaces, and maintainable digital products without agency overhead.',
            ],
            [
                'key' => 'about_summary',
                'group' => 'about',
                'value' => 'We work directly with founders, communities, and organizations to turn rough specifications into reliable web software. Every build prioritizes clean data architecture, readable code, and practical deployment.',
            ],
            [
                'key' => 'workflow_step_1_title',
                'group' => 'workflow',
                'value' => '01 / Scope & Architecture',
            ],
            [
                'key' => 'workflow_step_1_desc',
                'group' => 'workflow',
                'value' => 'Define core user flows, data models, and technical constraints before writing production code.',
            ],
            [
                'key' => 'workflow_step_2_title',
                'group' => 'workflow',
                'value' => '02 / Iterative Build',
            ],
            [
                'key' => 'workflow_step_2_desc',
                'group' => 'workflow',
                'value' => 'Develop backend logic, database migrations, and responsive interfaces in verifiable milestones.',
            ],
            [
                'key' => 'workflow_step_3_title',
                'group' => 'workflow',
                'value' => '03 / Verification & Handover',
            ],
            [
                'key' => 'workflow_step_3_desc',
                'group' => 'workflow',
                'value' => 'Test critical paths, deploy to production infrastructure, and deliver clean repository documentation.',
            ],
            [
                'key' => 'contact_email',
                'group' => 'contact',
                'value' => 'hello@ajocorp.id',
            ],
            [
                'key' => 'contact_number',
                'group' => 'contact',
                'value' => '086712418418',
            ],
            [
                'key' => 'contact_location',
                'group' => 'contact',
                'value' => 'Surabaya, Indonesia',
            ],
        ];

        foreach ($settings as $setting) {
            SiteSetting::query()->updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
