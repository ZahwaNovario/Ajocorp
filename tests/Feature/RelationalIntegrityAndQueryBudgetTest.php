<?php

namespace Tests\Feature;

use App\Domain\Enums\InquiryStatus;
use App\Domain\Exceptions\InvalidStatusTransitionException;
use App\Models\Inquiry;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Services\TurnstileVerifier;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RelationalIntegrityAndQueryBudgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_projects_link_relationally_to_services_and_team_members_and_cascade_cleanly(): void
    {
        $service = Service::query()->create([
            'title' => 'Custom Web Applications',
            'slug' => 'custom-web-apps',
            'summary' => 'Structured Laravel builds.',
            'deliverables' => ['Schema design'],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $member = TeamMember::query()->create([
            'name' => 'Raka Pratama',
            'role' => 'Lead Backend Engineer',
            'bio' => 'Designs Laravel systems and relational schemas.',
            'sort_order' => 1,
        ]);

        $project = Project::query()->create([
            'title' => 'Warehouse Operations Portal',
            'slug' => 'warehouse-operations-portal',
            'client_name' => 'Nusantara Logistics',
            'summary' => 'Inventory tracking and dispatch workflow portal.',
            'challenge' => 'Legacy spreadsheets caused stock mismatches.',
            'solution' => 'Normalized Laravel schema with Filament operations panel.',
            'tech_stack' => ['Laravel', 'Filament', 'Tailwind CSS'],
            'status' => 'completed',
            'is_featured' => true,
            'sort_order' => 1,
        ]);

        $project->services()->attach($service->id, ['sort_order' => 1]);
        $project->teamMembers()->attach($member->id, ['role_on_project' => 'Principal Architect', 'sort_order' => 1]);

        $this->assertDatabaseHas('project_service', [
            'project_id' => $project->id,
            'service_id' => $service->id,
        ]);

        $this->assertDatabaseHas('project_team_member', [
            'project_id' => $project->id,
            'team_member_id' => $member->id,
            'role_on_project' => 'Principal Architect',
        ]);

        $response = $this->get(route('projects.show', $project));
        $response->assertOk()
            ->assertSee('Warehouse Operations Portal')
            ->assertSee('Custom Web Applications')
            ->assertSee('Raka Pratama')
            ->assertSee('Principal Architect');

        $project->delete();

        $this->assertDatabaseMissing('project_service', ['project_id' => $project->id]);
        $this->assertDatabaseMissing('project_team_member', ['project_id' => $project->id]);
    }

    public function test_inquiries_service_id_enforces_sql_foreign_key_constraint(): void
    {
        $this->expectException(QueryException::class);

        Inquiry::query()->create([
            'name' => 'Invalid FK',
            'email' => 'fk@example.com',
            'service_id' => 999999,
            'project_brief' => 'Attempting to attach a non-existent service foreign key.',
            'status' => 'new',
        ]);
    }

    public function test_home_and_project_catalog_respect_strict_query_budgets_without_n_plus_one(): void
    {
        SiteSetting::query()->create(['key' => 'brand_name', 'group' => 'identity', 'value' => 'Ajocorp']);
        SiteSetting::query()->create(['key' => 'hero_headline', 'group' => 'hero', 'value' => 'Structured web builds.']);

        $services = collect(range(1, 3))->map(fn (int $i) => Service::query()->create([
            'title' => "Service {$i}",
            'slug' => "service-{$i}",
            'summary' => "Summary {$i}",
            'deliverables' => ['Deliverable A'],
            'sort_order' => $i,
            'is_active' => true,
        ]));

        $members = collect(range(1, 3))->map(fn (int $i) => TeamMember::query()->create([
            'name' => "Engineer {$i}",
            'role' => 'Fullstack Engineer',
            'bio' => "Bio {$i}",
            'sort_order' => $i,
        ]));

        foreach (range(1, 12) as $idx) {
            $project = Project::query()->create([
                'title' => "Case Study {$idx}",
                'slug' => "case-study-{$idx}",
                'client_name' => "Client {$idx}",
                'summary' => "Verified summary for case study {$idx}.",
                'tech_stack' => ['Laravel', 'Tailwind CSS'],
                'status' => 'completed',
                'is_featured' => $idx <= 6,
                'sort_order' => $idx,
            ]);

            $project->services()->attach($services[$idx % 3]->id, ['sort_order' => 1]);
            $project->teamMembers()->attach($members[$idx % 3]->id, ['role_on_project' => 'Engineer', 'sort_order' => 1]);
        }

        // Cold home request populates caches.
        $coldQueries = 0;
        DB::listen(static function () use (&$coldQueries): void {
            $coldQueries++;
        });

        $this->get(route('home'))->assertOk()->assertSee('Structured web builds.');
        $this->assertLessThanOrEqual(7, $coldQueries, "Cold home executed {$coldQueries} SQL queries.");

        // Warm home request reads settings, services, and team members from cache (constant O(1) queries, zero N+1).
        $warmQueries = 0;
        DB::listen(static function () use (&$warmQueries): void {
            $warmQueries++;
        });

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Case Study 1')
            ->assertSee('Case Study 6');

        $this->assertLessThanOrEqual(3, $warmQueries, "Warm home executed {$warmQueries} SQL queries; expected <= 3.");

        // Projects catalog with 12 projects + eager-loaded services & teamMembers must remain constant <= 5 queries.
        $catalogQueries = 0;
        DB::listen(static function () use (&$catalogQueries): void {
            $catalogQueries++;
        });

        $this->get(route('projects.index'))
            ->assertOk()
            ->assertSee('Case Study 1')
            ->assertSee('Case Study 12');

        $this->assertLessThanOrEqual(5, $catalogQueries, "Project catalog executed {$catalogQueries} SQL queries; possible N+1.");
    }

    public function test_model_observers_invalidate_caches_immediately_on_write(): void
    {
        $setting = SiteSetting::query()->create([
            'key' => 'hero_headline',
            'group' => 'hero',
            'value' => 'Initial studio headline.',
        ]);

        $service = Service::query()->create([
            'title' => 'Initial Service',
            'slug' => 'initial-service',
            'summary' => 'Initial service summary.',
            'deliverables' => [],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $member = TeamMember::query()->create([
            'name' => 'Initial Member',
            'role' => 'Architect',
            'sort_order' => 1,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Initial studio headline.')
            ->assertSee('Initial Service')
            ->assertSee('Initial Member');

        $setting->update(['value' => 'Updated studio headline.']);
        $service->update(['title' => 'Updated Service']);
        $member->update(['name' => 'Updated Member']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Updated studio headline.')
            ->assertSee('Updated Service')
            ->assertSee('Updated Member')
            ->assertDontSee('Initial studio headline.');
    }

    public function test_projects_index_filters_by_active_service_slug_safely(): void
    {
        $web = Service::query()->create([
            'title' => 'Web Platforms',
            'slug' => 'web-platforms',
            'summary' => 'Web apps.',
            'deliverables' => [],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $audit = Service::query()->create([
            'title' => 'Security Audits',
            'slug' => 'security-audits',
            'summary' => 'Hardening.',
            'deliverables' => [],
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $pWeb = Project::query()->create([
            'title' => 'Community Portal',
            'slug' => 'community-portal',
            'summary' => 'Member hub.',
            'status' => 'completed',
            'is_featured' => false,
            'sort_order' => 1,
        ]);
        $pWeb->services()->attach($web->id);

        $pAudit = Project::query()->create([
            'title' => 'Legacy Hardening',
            'slug' => 'legacy-hardening',
            'summary' => 'Audit engagement.',
            'status' => 'completed',
            'is_featured' => false,
            'sort_order' => 2,
        ]);
        $pAudit->services()->attach($audit->id);

        $this->get(route('projects.index', ['service' => 'web-platforms']))
            ->assertOk()
            ->assertSee('Community Portal')
            ->assertDontSee('Legacy Hardening');

        $this->get(route('projects.index', ['service' => '../../etc/passwd']))
            ->assertOk()
            ->assertSee('Community Portal')
            ->assertSee('Legacy Hardening');
    }

    public function test_turnstile_executes_at_most_once_per_submission_and_blocks_ssrf_targets(): void
    {
        config([
            'services.turnstile.site_key' => 'test-site-key',
            'services.turnstile.secret_key' => 'test-secret-key',
            // Public IP literal: SafeUrl DNS is deterministic without network access.
            'services.turnstile.verify_url' => 'https://1.1.1.1/turnstile/v0/siteverify',
        ]);

        Http::fake([
            '1.1.1.1/*' => Http::response(['success' => true]),
        ]);

        $this->post(route('inquiries.store'), [
            'name' => 'Dina Kartika',
            'email' => 'dina@example.com',
            'project_brief' => 'Need an operations dashboard built on Laravel and Filament.',
            'turnstile_token' => 'single-use-token',
        ])->assertSessionHasNoErrors();

        // Must execute exactly 1 outbound verification call, never repeated retries/duplicate calls.
        Http::assertSentCount(1);

        // Now verify SSRF defense blocks private/loopback URLs before any HTTP request is sent.
        Http::fake();
        config(['services.turnstile.verify_url' => 'http://127.0.0.1:8080/internal-verify']);

        $verifier = app(TurnstileVerifier::class);
        $this->assertFalse($verifier->verify('any-token', '203.0.113.10'));
        Http::assertNothingSent();
    }

    public function test_inquiry_repository_enforces_status_transition_state_machine(): void
    {
        $inquiry = Inquiry::query()->create([
            'name' => 'Sinta Wijaya',
            'email' => 'sinta@example.com',
            'project_brief' => 'Refactor legacy reporting module into Laravel.',
            'status' => InquiryStatus::New->value,
        ]);

        $repo = app(\App\Application\Contracts\InquiryRepository::class);

        $repo->transitionStatus($inquiry, InquiryStatus::Reviewed);
        $this->assertSame(InquiryStatus::Reviewed->value, $inquiry->fresh()->status);

        $repo->transitionStatus($inquiry, InquiryStatus::Closed);
        $this->assertSame(InquiryStatus::Closed->value, $inquiry->fresh()->status);

        $this->expectException(InvalidStatusTransitionException::class);
        $repo->transitionStatus($inquiry, InquiryStatus::New);
    }
}
