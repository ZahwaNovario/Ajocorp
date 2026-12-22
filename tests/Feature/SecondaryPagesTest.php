<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\TeamMember;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecondaryPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_services_process_and_studio_pages_render_with_shared_content(): void
    {
        $service = Service::query()->create([
            'title' => 'Custom Web Applications',
            'slug' => 'custom-web',
            'summary' => 'Laravel builds with relational schemas.',
            'deliverables' => ['Schema and migrations'],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        TeamMember::query()->create(['name' => 'Raka Pratama', 'role' => 'Principal Engineer', 'sort_order' => 1]);

        $this->get(route('services.index'))
            ->assertOk()
            ->assertSee('What we build.')
            ->assertSee($service->title)
            ->assertSee('Schema and migrations')
            ->assertSee('All services');

        $this->get(route('process.index'))
            ->assertOk()
            ->assertSee('Three phases, start to handover.')
            ->assertSee('Scope')
            ->assertSee('Handover');

        $this->get(route('studio.index'))
            ->assertOk()
            ->assertSee('The people you talk to.')
            ->assertSee('Raka Pratama')
            ->assertSee('Principal Engineer');
    }

    public function test_public_navigation_points_at_real_pages(): void
    {
        $response = $this->get(route('home'))->assertOk();

        $response->assertSee('aria-label="Primary"', false);
        $response->assertSee(route('services.index'), false);
        $response->assertSee(route('process.index'), false);
        $response->assertSee(route('studio.index'), false);
        $response->assertSee('brand/ajoclub-logo.png', false);
    }
}
