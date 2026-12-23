<?php

namespace Database\Seeders;

use App\Domain\Enums\InquiryStatus;
use App\Models\Inquiry;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Public content seed: services, studio team, projects, and a small set of
 * example inquiries for the admin console. Safe to re-run (updateOrCreate).
 * Tech stack tags stay as plain tool names; nothing here is public copy about
 * our own stack.
 */
class PortfolioDemoSeeder extends Seeder
{
    public function run(): void
    {
        $teamMembers = [
            [
                'name' => 'Raka Pratama',
                'role' => 'Lead Developer',
                'bio' => 'Turns messy spreadsheets and manual approvals into working web systems. Writes the plan, the code, and the handover notes.',
                'github_url' => 'https://github.com/ajocorp',
                'linkedin_url' => 'https://www.linkedin.com/company/ajocorp',
                'sort_order' => 1,
            ],
            [
                'name' => 'Nadia Kusuma',
                'role' => 'Frontend Developer',
                'bio' => 'Builds the screens people use every day. Focused on clear layouts, fast pages, and working well on phones.',
                'github_url' => 'https://github.com/ajocorp',
                'linkedin_url' => 'https://www.linkedin.com/company/ajocorp',
                'sort_order' => 2,
            ],
            [
                'name' => 'Dimas Santoso',
                'role' => 'QA & Security',
                'bio' => 'Checks every release before it ships. Writes the tests, reviews access rules, and keeps a clean backup and rollback plan.',
                'github_url' => 'https://github.com/ajocorp',
                'linkedin_url' => 'https://www.linkedin.com/company/ajocorp',
                'sort_order' => 3,
            ],
        ];

        $seededMembers = collect($teamMembers)->mapWithKeys(
            fn (array $member): array => [
                $member['name'] => TeamMember::query()->updateOrCreate(
                    ['name' => $member['name']],
                    $member
                ),
            ]
        );

        $projects = [
            [
                'slug' => 'karya-ops-portal',
                'title' => 'Karya Operations Portal',
                'client_name' => 'Karya Logistik Nusantara',
                'summary' => 'Daily dispatch schedules, stock approvals, and branch reports for a logistics team that used to run on spreadsheets.',
                'challenge' => 'Warehouse and finance tracked the same deliveries in separate spreadsheets. Stock counts disagreed and month-end reconciliation took days.',
                'solution' => 'One shared record for each delivery. Approvals happen in the system with a name and timestamp, and reports come straight from the same data.',
                'tech_stack' => ['Web app', 'Admin panel', 'PostgreSQL', 'Responsive UI'],
                'live_url' => 'https://ajocorp.id',
                'repo_url' => null,
                'status' => 'completed',
                'is_featured' => true,
                'sort_order' => 1,
                'services' => ['custom-web-applications', 'refactoring-security-hardening'],
                'members' => ['Raka Pratama', 'Dimas Santoso'],
            ],
            [
                'slug' => 'surabaya-makers-hub',
                'title' => 'Surabaya Makers Community Hub',
                'client_name' => 'Kolektif Karya Surabaya',
                'summary' => 'Member directory, event calendar, and workshop archive for a makers collective, with pages their volunteer editors update themselves.',
                'challenge' => 'Events lived on three social accounts and a shared drive. Visitors could not find the next workshop, and every page edit needed a volunteer with coding skills.',
                'solution' => 'A simple publishing form for events and member profiles. Pages load fast on phones, and the calendar stays current without a developer.',
                'tech_stack' => ['Company site', 'Member directory', 'Event calendar', 'Search'],
                'live_url' => 'https://ajocorp.id',
                'repo_url' => null,
                'status' => 'completed',
                'is_featured' => true,
                'sort_order' => 2,
                'services' => ['company-community-platforms', 'custom-web-applications'],
                'members' => ['Raka Pratama', 'Nadia Kusuma'],
            ],
            [
                'slug' => 'finara-ledger-console',
                'title' => 'Finara Multi-Branch Ledger Console',
                'client_name' => 'Finara Distribusi',
                'summary' => 'Stock valuation, branch approvals, and printable statements for a distributor with several warehouses.',
                'challenge' => 'The old system was a set of scripts nobody wanted to touch. A wrong approval could not be undone, and reports were built by hand in Excel.',
                'solution' => 'Rebuilt the approval flow with fixed steps and a log of who changed what. Reports now come from the same records, and every critical path has a test.',
                'tech_stack' => ['Legacy audit', 'Branch approvals', 'Stock reports', 'PDF export'],
                'live_url' => 'https://ajocorp.id',
                'repo_url' => null,
                'status' => 'in_progress',
                'is_featured' => true,
                'sort_order' => 3,
                'services' => ['refactoring-security-hardening', 'custom-web-applications'],
                'members' => ['Raka Pratama', 'Nadia Kusuma', 'Dimas Santoso'],
            ],
            [
                'slug' => 'nusantara-branch-consolidator',
                'title' => 'Nusantara Branch Consolidator',
                'client_name' => 'Nusantara Retail Group',
                'summary' => 'Head-office reporting workspace that rolls up daily branch sales, stock movements, and approval queues into one ledger.',
                'challenge' => 'Twelve branches emailed spreadsheets to finance, and the consolidated report was three days late every month.',
                'solution' => 'Branches, ledgers, and stock movements share one record, then roll up into a head-office report each evening with access limited by branch.',
                'tech_stack' => ['Branch reports', 'Stock ledger', 'Approval queue', 'Role access'],
                'live_url' => 'https://ajocorp.id',
                'repo_url' => null,
                'status' => 'completed',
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
                'repo_url' => null,
                'status' => 'in_progress',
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
                'repo_url' => null,
                'status' => 'coming_soon',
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
                'repo_url' => null,
                'status' => 'draft',
                'is_featured' => false,
                'sort_order' => 7,
                'services' => ['company-community-platforms'],
                'members' => ['Nadia Kusuma'],
            ],
        ];

        $serviceMap = Service::query()->pluck('id', 'slug');

        foreach ($projects as $entry) {
            $serviceSlugs = $entry['services'];
            $memberNames = $entry['members'];
            unset($entry['services'], $entry['members']);

            $project = Project::query()->updateOrCreate(
                ['slug' => $entry['slug']],
                $entry
            );

            $serviceIds = collect($serviceSlugs)
                ->map(fn (string $slug): ?int => $serviceMap->get($slug))
                ->filter()
                ->values()
                ->all();

            $memberIds = collect($memberNames)
                ->map(fn (string $name): ?int => $seededMembers->get($name)?->id)
                ->filter()
                ->values()
                ->all();

            $project->services()->sync($serviceIds);
            $project->teamMembers()->sync($memberIds);
        }

        $customWebService = $serviceMap->get('custom-web-applications');
        $refactorService = $serviceMap->get('refactoring-security-hardening');

        Inquiry::query()->updateOrCreate(
            ['email' => 'ops@karyalogistik.example'],
            [
                'service_id' => $customWebService,
                'name' => 'Budi Hartono',
                'contact_info' => '081200001111',
                'budget_range' => 'IDR 25M - 40M',
                'status' => InquiryStatus::New->value,
                'project_brief' => 'We need an internal dispatch and inventory dashboard connected to our existing SQL database.',
            ]
        );

        Inquiry::query()->updateOrCreate(
            ['email' => 'engineering@finaradistribusi.example'],
            [
                'service_id' => $refactorService,
                'name' => 'Sinta Wijaya',
                'contact_info' => '081200002222',
                'budget_range' => 'IDR 35M - 55M',
                'status' => InquiryStatus::Reviewed->value,
                'project_brief' => 'Looking to audit and refactor a legacy PHP 7 application into Laravel with proper test coverage.',
            ]
        );
    }
}
