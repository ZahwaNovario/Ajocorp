<?php

namespace Tests\Feature;

use App\Filament\Resources\CatalogItems\Pages\ManageCatalogItems;
use App\Models\CatalogCategory;
use App\Models\CatalogItem;
use App\Models\Service;
use App\Models\User;
use Filament\Actions\CreateAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    private function category(string $slug = 'saas', string $name = 'SaaS', array $overrides = []): CatalogCategory
    {
        return CatalogCategory::query()->create(array_merge([
            'name' => $name,
            'slug' => $slug,
            'description' => 'SaaS templates.',
            'sort_order' => 1,
            'is_active' => true,
        ], $overrides));
    }

    private function item(array $overrides = []): CatalogItem
    {
        return CatalogItem::query()->create(array_merge([
            'title' => 'Atur - Editorial SaaS',
            'slug' => 'saas-1',
            'summary' => 'Editorial SaaS template with scroll storytelling.',
            'description' => 'Editorial SaaS template with scroll storytelling.',
            'features' => ['SaaS', 'Editorial'],
            'tech_stack' => ['Laravel', 'Blade', 'Tailwind CSS'],
            'status' => 'published',
            'is_featured' => true,
            'sort_order' => 1,
        ], $overrides));
    }

    public function test_catalog_index_lists_public_items_and_hides_drafts(): void
    {
        $category = $this->category();
        $published = $this->item(['catalog_category_id' => $category->id]);

        $comingSoon = $this->item([
            'title' => 'Coming Soon Template',
            'slug' => 'coming-soon-template',
            'catalog_category_id' => $category->id,
            'status' => 'coming_soon',
        ]);

        $draft = $this->item([
            'title' => 'Draft Template',
            'slug' => 'draft-template',
            'catalog_category_id' => $category->id,
            'status' => 'draft',
        ]);

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee('Ready-made starting points.')
            ->assertSee($published->title)
            ->assertSee($comingSoon->title)
            ->assertDontSee($draft->title);
    }

    public function test_catalog_index_filters_by_active_category(): void
    {
        $company = $this->category();
        $store = $this->category('restaurant', 'Restaurant', ['sort_order' => 2]);

        $companyItem = $this->item(['catalog_category_id' => $company->id]);
        $storeItem = $this->item([
            'title' => 'Sasana - Fine Dining',
            'slug' => 'restaurant-1',
            'catalog_category_id' => $store->id,
            'sort_order' => 2,
        ]);

        $this->get(route('catalog.index', ['category' => 'restaurant']))
            ->assertOk()
            ->assertSee($storeItem->title)
            ->assertDontSee($companyItem->title);
    }

    public function test_catalog_show_renders_details_preview_links_and_related_items(): void
    {
        $category = $this->category();
        $service = Service::query()->create([
            'title' => 'Company and Community Platforms',
            'slug' => 'company-community-platforms',
            'summary' => 'Platform work.',
            'deliverables' => [],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $item = $this->item([
            'catalog_category_id' => $category->id,
            'service_id' => $service->id,
            'starting_price' => 5000000,
            'preview_key' => 'saas-1',
            'demo_url' => 'https://example.com/demo',
        ]);

        $related = $this->item([
            'title' => 'Kas - Dashboard-First SaaS',
            'slug' => 'saas-2',
            'catalog_category_id' => $category->id,
            'sort_order' => 2,
        ]);

        $this->get(route('catalog.show', $item))
            ->assertOk()
            ->assertSee($item->title)
            ->assertSee('Company and Community Platforms')
            ->assertSee('Rp 5.000.000')
            ->assertSee('Open live preview')
            ->assertSee(route('catalog.preview', $item), false)
            ->assertSee('https://example.com/demo', false)
            ->assertSee($related->title);
    }

    public function test_catalog_show_drops_unsafe_demo_urls(): void
    {
        $item = $this->item(['demo_url' => 'javascript:alert(1)']);

        $this->get(route('catalog.show', $item))
            ->assertOk()
            ->assertDontSee('javascript:alert', false);
    }

    public function test_catalog_show_hides_drafts_and_rejects_invalid_slugs(): void
    {
        $draft = $this->item(['status' => 'draft']);

        $this->get(route('catalog.show', $draft))->assertNotFound();
        $this->get('/catalog/invalid.slug')->assertNotFound();
    }

    public function test_catalog_preview_renders_registered_blade_view_for_public_item(): void
    {
        $item = $this->item(['preview_key' => 'saas-1']);

        $response = $this->get(route('catalog.preview', $item));

        $response->assertOk()
            ->assertSee('data-preview-root="saas-1"', false)
            ->assertSee('Atur')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_all_registered_preview_views_exist_and_render_for_public_items(): void
    {
        $category = $this->category();

        foreach (array_keys(config('catalog.previews', [])) as $index => $previewKey) {
            $preview = config("catalog.previews.{$previewKey}");

            $this->assertTrue(
                view()->exists($preview['view']),
                "Preview view missing for {$previewKey}"
            );

            $item = $this->item([
                'title' => $preview['label'],
                'slug' => $previewKey,
                'catalog_category_id' => $category->id,
                'preview_key' => $previewKey,
                'sort_order' => $index + 1,
            ]);

            $this->get(route('catalog.preview', $item))
                ->assertOk()
                ->assertSee('data-preview-root="'.$previewKey.'"', false);
        }
    }

    public function test_catalog_preview_returns_not_found_for_draft_or_missing_preview(): void
    {
        $draft = $this->item(['slug' => 'draft-item', 'preview_key' => 'saas-1', 'status' => 'draft']);
        $withoutPreview = $this->item(['slug' => 'without-preview', 'preview_key' => null]);
        $unknownPreview = $this->item(['slug' => 'unknown-preview', 'preview_key' => 'missing-template']);

        $this->get(route('catalog.preview', $draft))->assertNotFound();
        $this->get(route('catalog.preview', $withoutPreview))->assertNotFound();
        $this->get(route('catalog.preview', $unknownPreview))->assertNotFound();
    }

    public function test_catalog_policies_allow_editors_to_manage_and_restrict_deletion_to_admins(): void
    {
        $category = $this->category();
        $item = $this->item(['catalog_category_id' => $category->id]);

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);
        $member = User::factory()->create(['role' => User::ROLE_MEMBER]);

        $this->assertTrue($admin->can('delete', $item));
        $this->assertTrue($admin->can('delete', $category));

        $this->assertTrue($editor->can('update', $item));
        $this->assertTrue($editor->can('update', $category));
        $this->assertFalse($editor->can('delete', $item));
        $this->assertFalse($editor->can('delete', $category));

        $this->assertFalse($member->can('viewAny', CatalogItem::class));
        $this->assertFalse($member->can('viewAny', CatalogCategory::class));
    }

    public function test_admin_catalog_resources_are_reachable_for_authorized_users(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->get('/admin/catalog-items')->assertOk();
        $this->actingAs($admin)->get('/admin/catalog-categories')->assertOk();
    }

    public function test_admin_can_create_catalog_item_with_registered_preview(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $category = $this->category();

        Livewire::actingAs($admin)
            ->test(ManageCatalogItems::class)
            ->callAction(CreateAction::class, data: [
                'title' => 'Landing Page Starter',
                'slug' => 'landing-page-starter',
                'catalog_category_id' => $category->id,
                'status' => 'published',
                'summary' => 'A focused single-page site for a campaign or launch.',
                'preview_key' => 'saas-1',
                'is_featured' => true,
                'sort_order' => 3,
            ])
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('catalog_items', [
            'slug' => 'landing-page-starter',
            'preview_key' => 'saas-1',
            'status' => 'published',
        ]);
    }

    public function test_catalog_item_form_requires_preview_key_to_be_registered_when_present(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        Livewire::actingAs($admin)
            ->test(ManageCatalogItems::class)
            ->callAction(CreateAction::class, data: [
                'title' => 'Broken Preview Item',
                'slug' => 'broken-preview-item',
                'status' => 'draft',
                'summary' => 'Summary.',
                'preview_key' => 'not-registered',
                'is_featured' => false,
                'sort_order' => 0,
            ])
            ->assertHasActionErrors(['preview_key']);

        Livewire::actingAs($admin)
            ->test(ManageCatalogItems::class)
            ->callAction(CreateAction::class, data: [
                'title' => 'No Preview Item',
                'slug' => 'no-preview-item',
                'status' => 'draft',
                'summary' => 'Summary.',
                'preview_key' => null,
                'is_featured' => false,
                'sort_order' => 0,
            ])
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('catalog_items', [
            'slug' => 'no-preview-item',
            'preview_key' => null,
        ]);
    }
}
