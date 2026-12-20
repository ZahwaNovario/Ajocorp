<?php

namespace Tests\Feature\Security;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicProjectVisibilityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createProject(array $overrides = []): Project
    {
        return Project::query()->create(array_merge([
            'title' => 'Public Project',
            'slug' => 'public-project',
            'client_name' => 'Ajocorp',
            'summary' => 'A public case study.',
            'tech_stack' => ['Laravel'],
            'status' => 'completed',
            'is_featured' => false,
            'sort_order' => 1,
        ], $overrides));
    }

    public function test_project_index_only_lists_publicly_visible_statuses(): void
    {
        $published = $this->createProject(['slug' => 'published-project', 'title' => 'Published Project']);
        $comingSoon = $this->createProject([
            'slug' => 'coming-soon-project',
            'title' => 'Coming Soon Project',
            'status' => 'coming_soon',
        ]);
        $draft = $this->createProject([
            'slug' => 'draft-project',
            'title' => 'Draft Project',
            'status' => 'draft',
        ]);

        $this->get(route('projects.index'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertSee($comingSoon->title)
            ->assertDontSee($draft->title);
    }

    public function test_project_show_hides_non_public_records_and_rejects_invalid_slugs(): void
    {
        $published = $this->createProject();
        $draft = $this->createProject([
            'slug' => 'hidden-draft',
            'title' => 'Hidden Draft',
            'status' => 'draft',
        ]);

        $this->get(route('projects.show', $published))->assertOk()->assertSee($published->title);
        $this->get(route('projects.show', $draft))->assertNotFound();
        $this->get('/projects/invalid.slug')->assertNotFound();
    }

    public function test_home_featured_projects_exclude_non_public_records(): void
    {
        $published = $this->createProject([
            'slug' => 'featured-published',
            'title' => 'Featured Published',
            'is_featured' => true,
        ]);
        $draft = $this->createProject([
            'slug' => 'featured-draft',
            'title' => 'Featured Draft',
            'status' => 'draft',
            'is_featured' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title);
    }
}
