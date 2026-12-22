<?php

namespace Tests\Feature;

use App\Filament\Pages\Dashboard;
use App\Models\Inquiry;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'name' => 'Raka Pratama',
            'role' => User::ROLE_ADMIN,
            'password' => 'secret-password',
        ]);
    }

    public function test_guests_are_redirected_from_panel_pages(): void
    {
        $this->get('/admin')->assertRedirect();
        $this->get('/admin/inquiries')->assertRedirect();
    }

    public function test_dashboard_renders_real_operational_counts_for_an_admin(): void
    {
        $admin = $this->admin();

        $service = Service::query()->create([
            'title' => 'Web Application Development',
            'slug' => 'web-application-development',
            'summary' => 'Laravel builds',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Project::query()->create([
            'title' => 'Ops Portal',
            'slug' => 'ops-portal',
            'client_name' => 'Karya Logistik',
            'summary' => 'Internal portal',
            'status' => 'completed',
            'is_featured' => true,
            'sort_order' => 1,
            'tech_stack' => ['Laravel', 'PostgreSQL'],
        ]);

        TeamMember::query()->create([
            'name' => 'Nadia Kusuma',
            'role' => 'Interaction Engineer',
            'sort_order' => 1,
        ]);

        Inquiry::query()->create([
            'name' => 'Budi Hartono',
            'email' => 'budi@example.com',
            'project_brief' => 'Warehouse dispatch application with role scoped approvals.',
            'budget_range' => 'IDR 25M - 40M',
            'status' => 'new',
            'service_id' => $service->id,
        ]);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertOk();
        $response->assertSee('Raka', false);
        $response->assertSee('Total inquiries');
        $response->assertSee('Ops Portal');
        $response->assertSee('Web Application Development');

        $component = Livewire::actingAs($admin)->test(Dashboard::class);

        $component->assertViewHas('open', 1);
        $component->assertViewHas('tiles', fn (array $tiles): bool => $tiles[0][1] === 1 && $tiles[1][1] === 1 && $tiles[2][1] === 1);
        $component->assertViewHas('featured', fn ($featured): bool => count($featured) === 1);

        // Pipeline must add the rupiah figure (IDR 25M - 40M -> 32.5M), not "$25".
        $component->assertViewHas('pipeline', 32_500_000);
    }

    public function test_dashboard_empty_state_renders_without_records(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertOk();
        $response->assertSee('Pipeline value');
        $response->assertSee('Total inquiries');
        $response->assertSee('Recent activities');
        $response->assertSee('Rp 0', false);

        $component = Livewire::actingAs($admin)->test(Dashboard::class);
        $component->assertViewHas('pipeline', 0);
        $component->assertViewHas('featured', fn ($featured): bool => count($featured) === 0);
        $component->assertViewHas('feed', fn ($feed): bool => count($feed) === 0);
    }

    public function test_modal_resource_pages_render_and_create_records(): void
    {
        $admin = $this->admin();

        foreach (['/admin/inquiries', '/admin/projects', '/admin/services', '/admin/site-settings', '/admin/team-members'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }

        Livewire::actingAs($admin)
            ->test(\App\Filament\Resources\Services\Pages\ManageServices::class)
            ->callAction('create', data: [
                'title' => 'Security Hardening',
                'slug' => 'security-hardening',
                'summary' => 'Audit and hardening work.',
                'is_active' => true,
                'sort_order' => 2,
            ])
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('services', ['slug' => 'security-hardening']);
    }

    public function test_new_inquiry_notifies_panel_users(): void
    {
        $admin = $this->admin();

        Inquiry::query()->create([
            'name' => 'Sinta Wijaya',
            'email' => 'sinta@example.com',
            'project_brief' => 'Legacy PHP refactor with an admin dashboard.',
            'status' => 'new',
        ]);

        $this->assertSame(1, DB::table('notifications')->where('notifiable_id', $admin->id)->count());
    }
}
