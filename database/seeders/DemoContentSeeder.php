<?php

namespace Database\Seeders;

use App\Domain\Enums\InquiryStatus;
use App\Domain\Enums\ProjectStatus;
use App\Models\Inquiry;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Relational demo content for the admin dashboard and public pages. Only runs
 * when explicitly requested (or on an empty database) so admin edits are not
 * overwritten by a re-seed.
 */
class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        if (! Project::query()->exists() && ! Inquiry::query()->exists()) {
            $this->call(PortfolioDemoSeeder::class);
        }

        $teamIds = \App\Models\TeamMember::query()->pluck('id', 'name');
        $serviceIds = Service::query()->pluck('id', 'slug');
        $customWeb = $serviceIds->get('custom-web-applications');
        $refactor = $serviceIds->get('refactoring-security-hardening');
        $community = $serviceIds->get('company-community-platforms');

        $extraProjects = [
            [
                'slug' => 'nusantara-branch-consolidator',
                'title' => 'Nusantara Branch Consolidator',
                'client_name' => 'Nusantara Retail Group',
                'summary' => 'Head-office reporting workspace that rolls up daily branch sales, stock movements, and approval queues into one ledger.',
                'challenge' => 'Twelve branches emailed spreadsheets to finance, and the consolidated report was three days late every month.',
                'solution' => 'Branches, ledgers, and stock movements share one record, then roll up into a head-office report each evening with access limited by branch.',
                'tech_stack' => ['Branch reports', 'Stock ledger', 'Approval queue', 'Role access'],
                'live_url' => 'https://ajocorp.id',
                'status' => ProjectStatus::Completed->value,
                'is_featured' => false,
                'sort_order' => 4,
                'services' => ['custom-web-applications'],
                'members' => ['Raka Pratama', 'Dimas Santoso'],
            ],
            [
                'slug' => 'pustaka-arsip-digital',
                'title' => 'Pustaka Arsip Digital',
                'client_name' => 'Yayasan Cakrawala Timur',
                'summary' => 'Searchable archive for grant proposals, grantee reports, and board resolutions, with review before anything is published.',
                'challenge' => 'Years of proposal files sat on shared drives with no naming rule and no record of who approved what.',
                'solution' => 'Categorised documents with full-text search, secure downloads, and a review log attached to every resolution.',
                'tech_stack' => ['Document archive', 'Search', 'Review workflow', 'Audit log'],
                'live_url' => 'https://ajocorp.id',
                'status' => ProjectStatus::InProgress->value,
                'is_featured' => false,
                'sort_order' => 5,
                'services' => ['company-community-platforms', 'refactoring-security-hardening'],
                'members' => ['Nadia Kusuma', 'Dimas Santoso'],
            ],
            [
                'slug' => 'koperasi-simpan-pinjam',
                'title' => 'Koperasi Simpan Pinjam Console',
                'client_name' => 'Koperasi Karya Bersama',
                'summary' => 'Member savings, loan schedules, and monthly repayments with printable statements.',
                'challenge' => 'Loan schedules were calculated by hand, and late repayments were only noticed at month end.',
                'solution' => 'Loan rules live in one place. Schedules appear when a loan is approved, and reminders go out before each due date.',
                'tech_stack' => ['Savings ledger', 'Loan schedules', 'Payment reminders', 'Printable statements'],
                'live_url' => null,
                'status' => ProjectStatus::ComingSoon->value,
                'is_featured' => false,
                'sort_order' => 6,
                'services' => ['custom-web-applications'],
                'members' => ['Raka Pratama'],
            ],
            [
                'slug' => 'dapur-katering-menu-planner',
                'title' => 'Dapur Katering Menu Planner',
                'client_name' => 'Dapur Nusantara Katering',
                'summary' => 'Weekly menu planner, ingredient cost sheet, and delivery list for catering orders above fifty portions.',
                'challenge' => 'Margins were guessed by hand, and the kitchen found out about missing ingredients on delivery morning.',
                'solution' => 'Menu items, recipes, and supplier prices live in one place. Each order shows cost per portion and produces a purchase list for the kitchen.',
                'tech_stack' => ['Menu planner', 'Cost sheet', 'Purchase list', 'Order margin'],
                'live_url' => null,
                'status' => ProjectStatus::Draft->value,
                'is_featured' => false,
                'sort_order' => 7,
                'services' => ['company-community-platforms'],
                'members' => ['Nadia Kusuma'],
            ],
        ];

        foreach ($extraProjects as $entry) {
            $serviceSlugs = $entry['services'];
            $memberNames = $entry['members'];
            unset($entry['services'], $entry['members']);

            $project = Project::query()->updateOrCreate(['slug' => $entry['slug']], $entry);

            $project->services()->sync(
                collect($serviceSlugs)->map(fn (string $slug): ?int => $serviceIds->get($slug))->filter()->values()->all()
            );
            $project->teamMembers()->sync(
                collect($memberNames)->map(fn (string $name): ?int => $teamIds->get($name))->filter()->values()->all()
            );
        }

        $extraInquiries = [
            ['name' => 'Hendra Wijaya', 'email' => 'hendra@nusantararetail.example', 'contact' => '081300001101', 'service' => $customWeb, 'budget' => 'IDR 40M - 60M', 'status' => InquiryStatus::Reviewed->value, 'days' => 190, 'brief' => 'We want a head-office dashboard consolidating branch sales and stock approvals from twelve outlets.'],
            ['name' => 'Maya Lestari', 'email' => 'maya@cakrawalatimur.example', 'contact' => '081300001102', 'service' => $community, 'budget' => '15-25 million IDR', 'status' => InquiryStatus::Contacted->value, 'days' => 165, 'brief' => 'Digital archive for grant proposals with searchable categories and an approval log.'],
            ['name' => 'Agus Salim', 'email' => 'agus@karyabersama.example', 'contact' => '081300001103', 'service' => $customWeb, 'budget' => 'IDR 35M - 50M', 'status' => InquiryStatus::New->value, 'days' => 135, 'brief' => 'Savings and loan console for a cooperative, including repayment schedules and printable statements.'],
            ['name' => 'Rina Kartika', 'email' => 'rina@dapurnusantara.example', 'contact' => '081300001104', 'service' => $community, 'budget' => '10-20 million IDR', 'status' => InquiryStatus::Closed->value, 'days' => 120, 'brief' => 'Menu planner and ingredient cost sheet for catering orders above fifty portions.'],
            ['name' => 'Yusuf Maulana', 'email' => 'yusuf@logistikkarya.example', 'contact' => '081300001105', 'service' => $refactor, 'budget' => 'IDR 30M - 45M', 'status' => InquiryStatus::Closed->value, 'days' => 96, 'brief' => 'Audit a legacy inventory script and split its data and template layers into a tested web service.'],
            ['name' => 'Dewi Anggraini', 'email' => 'dewi@finaradistribusi.example', 'contact' => '081300001106', 'service' => $refactor, 'budget' => 'IDR 45M - 70M', 'status' => InquiryStatus::Contacted->value, 'days' => 70, 'brief' => 'Security hardening and test coverage for a multi-branch accounting application.'],
            ['name' => 'Bayu Prasetyo', 'email' => 'bayu@sejahteramandiri.example', 'contact' => '081300001107', 'service' => $customWeb, 'budget' => 'IDR 25M - 40M', 'status' => InquiryStatus::Closed->value, 'days' => 52, 'brief' => 'Field service scheduling portal with technician checklists and photo uploads.'],
            ['name' => 'Citra Halim', 'email' => 'citra@tokoartisan.example', 'contact' => '081300001108', 'service' => $community, 'budget' => '8-15 million IDR', 'status' => InquiryStatus::Closed->value, 'days' => 35, 'brief' => 'Product catalogue and wholesale order form for a small artisan furniture workshop.'],
            ['name' => 'Fajar Nugroho', 'email' => 'fajar@bumimandiri.example', 'contact' => '081300001109', 'service' => $customWeb, 'budget' => 'IDR 40M - 55M', 'status' => InquiryStatus::Reviewed->value, 'days' => 27, 'brief' => 'Vendor invoice matching tool with approval thresholds and export to accounting software.'],
            ['name' => 'Intan Permata', 'email' => 'intan@sekolahcerdas.example', 'contact' => '081300001110', 'service' => $community, 'budget' => '15-30 million IDR', 'status' => InquiryStatus::Contacted->value, 'days' => 19, 'brief' => 'Parent portal for report cards, attendance notices, and school fee reminders.'],
            ['name' => 'Rizky Ramadhan', 'email' => 'rizky@kopegtel.example', 'contact' => '081300001111', 'service' => $customWeb, 'budget' => 'IDR 35M - 50M', 'status' => InquiryStatus::New->value, 'days' => 12, 'brief' => 'Member loan application workflow with approver queues and a monthly dues ledger.'],
            ['name' => 'Sari Wulandari', 'email' => 'sari@kliniksehat.example', 'contact' => '081300001112', 'service' => $refactor, 'budget' => '20-35 million IDR', 'status' => InquiryStatus::New->value, 'days' => 8, 'brief' => 'Fix overlapping patient appointment queries and add automated feature tests.'],
            ['name' => 'Taufik Hidayat', 'email' => 'taufik@konstruksiprima.example', 'contact' => '081300001113', 'service' => $refactor, 'budget' => 'IDR 50M - 75M', 'status' => InquiryStatus::New->value, 'days' => 4, 'brief' => 'Move a legacy project-management site into a layered web architecture.'],
            ['name' => 'Utami Sari', 'email' => 'utami@galerikriya.example', 'contact' => '081300001114', 'service' => $community, 'budget' => 'IDR 12M - 20M', 'status' => InquiryStatus::Reviewed->value, 'days' => 1, 'brief' => 'Portfolio site for seventy artisans with filterable crafts, bios, and event listings.'],
        ];

        // Demo inquiries are keyed by email so re-seeding refreshes copy instead of
        // piling duplicates. Seeding never fires the admin notification observer.
        \Illuminate\Support\Facades\DB::transaction(function () use ($extraInquiries): void {
            foreach ($extraInquiries as $row) {
                $createdAt = now()->subDays($row['days'])->subMinutes(17 * $row['days']);
                $inquiry = Inquiry::query()->firstOrNew(['email' => $row['email']]);
                $inquiry->fill([
                    'name' => $row['name'],
                    'email' => $row['email'],
                    'contact_info' => $row['contact'],
                    'service_id' => $row['service'],
                    'budget_range' => $row['budget'],
                    'status' => $row['status'],
                    'project_brief' => $row['brief'],
                ]);
                if (! $inquiry->exists) {
                    $inquiry->created_at = $createdAt;
                }
                $inquiry->updated_at = $createdAt;
                $inquiry->saveQuietly();
            }
        });
    }
}
