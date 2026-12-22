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
                'value' => 'AjoClub',
            ],
            [
                'key' => 'hero_eyebrow',
                'group' => 'hero',
                'value' => 'Web studio · Surabaya',
            ],
            [
                'key' => 'hero_headline',
                'group' => 'hero',
                'value' => 'Your workflow, built into a system you own.',
            ],
            [
                'key' => 'hero_subheadline',
                'group' => 'hero',
                'value' => 'We design and build internal tools, company sites, and member platforms. You work with the people building it.',
            ],
            [
                'key' => 'about_summary',
                'group' => 'about',
                'value' => 'A small web studio in Surabaya. We build internal tools, company sites, and member platforms, and clean up legacy systems.',
            ],
            [
                'key' => 'workflow_step_1_title',
                'group' => 'workflow',
                'value' => 'Scope',
            ],
            [
                'key' => 'workflow_step_1_desc',
                'group' => 'workflow',
                'value' => 'We map how your team works today, decide what the system must do, and agree the phases in writing.',
            ],
            [
                'key' => 'workflow_step_2_title',
                'group' => 'workflow',
                'value' => 'Build',
            ],
            [
                'key' => 'workflow_step_2_desc',
                'group' => 'workflow',
                'value' => 'We build in short rounds and show working screens every week or two, so changes stay cheap.',
            ],
            [
                'key' => 'workflow_step_3_title',
                'group' => 'workflow',
                'value' => 'Handover',
            ],
            [
                'key' => 'workflow_step_3_desc',
                'group' => 'workflow',
                'value' => 'We test with your team, write the runbook, and hand over the system with full access.',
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
