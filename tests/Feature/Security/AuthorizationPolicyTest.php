<?php

namespace Tests\Feature\Security;

use App\Filament\Resources\CatalogCategories\CatalogCategoryResource;
use App\Filament\Resources\CatalogItems\CatalogItemResource;
use App\Filament\Resources\Inquiries\InquiryResource;
use App\Filament\Resources\Projects\ProjectResource;
use App\Filament\Resources\Services\ServiceResource;
use App\Filament\Resources\SiteSettings\SiteSettingResource;
use App\Filament\Resources\TeamMembers\TeamMemberResource;
use App\Models\CatalogCategory;
use App\Models\CatalogItem;
use App\Models\Inquiry;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AuthorizationPolicyTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    private function records(): array
    {
        $service = Service::query()->create([
            'title' => 'Web App',
            'slug' => 'web-app',
            'summary' => 'Web application development.',
            'deliverables' => [],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $category = CatalogCategory::query()->create([
            'name' => 'Company Website',
            'slug' => 'company-website',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        return [
            'catalogCategory' => $category,
            'catalogItem' => CatalogItem::query()->create([
                'catalog_category_id' => $category->id,
                'title' => 'Company Profile Starter',
                'slug' => 'company-profile-starter',
                'summary' => 'A starting point for company sites.',
                'status' => 'published',
                'is_featured' => false,
                'sort_order' => 1,
            ]),
            'project' => Project::query()->create([
                'title' => 'Project',
                'slug' => 'project',
                'summary' => 'Summary.',
                'status' => 'completed',
                'is_featured' => false,
                'sort_order' => 1,
            ]),
            'service' => $service,
            'inquiry' => Inquiry::query()->create([
                'name' => 'Lead',
                'email' => 'lead@example.com',
                'service_id' => $service->id,
                'project_brief' => 'A lead inquiry about a web application.',
                'status' => 'new',
            ]),
            'siteSetting' => SiteSetting::query()->create([
                'key' => 'brand_name',
                'group' => 'identity',
                'value' => 'Ajocorp',
            ]),
            'teamMember' => TeamMember::query()->create([
                'name' => 'Team Member',
                'role' => 'Developer',
                'sort_order' => 1,
            ]),
        ];
    }

    public function test_admin_can_manage_every_resource(): void
    {
        $admin = $this->userWithRole(User::ROLE_ADMIN);
        $records = $this->records();

        $this->assertTrue(Gate::forUser($admin)->allows('delete', $records['project']));
        $this->assertTrue(Gate::forUser($admin)->allows('deleteAny', Project::class));
        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', SiteSetting::class));
        $this->assertTrue(Gate::forUser($admin)->allows('update', $records['siteSetting']));
        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', TeamMember::class));
        $this->assertTrue(Gate::forUser($admin)->allows('delete', $records['teamMember']));
        $this->assertTrue(Gate::forUser($admin)->allows('delete', $records['catalogItem']));
        $this->assertTrue(Gate::forUser($admin)->allows('delete', $records['catalogCategory']));
    }

    public function test_editor_can_manage_content_but_cannot_delete_or_access_admin_only_resources(): void
    {
        $editor = $this->userWithRole(User::ROLE_EDITOR);
        $records = $this->records();

        $this->assertTrue(Gate::forUser($editor)->allows('viewAny', Project::class));
        $this->assertTrue(Gate::forUser($editor)->allows('create', Project::class));
        $this->assertTrue(Gate::forUser($editor)->allows('update', $records['project']));
        $this->assertFalse(Gate::forUser($editor)->allows('delete', $records['project']));
        $this->assertFalse(Gate::forUser($editor)->allows('deleteAny', Project::class));

        $this->assertTrue(Gate::forUser($editor)->allows('update', $records['service']));
        $this->assertFalse(Gate::forUser($editor)->allows('delete', $records['service']));

        $this->assertTrue(Gate::forUser($editor)->allows('viewAny', Inquiry::class));
        $this->assertTrue(Gate::forUser($editor)->allows('update', $records['inquiry']));
        $this->assertFalse(Gate::forUser($editor)->allows('delete', $records['inquiry']));

        $this->assertFalse(Gate::forUser($editor)->allows('viewAny', SiteSetting::class));
        $this->assertFalse(Gate::forUser($editor)->allows('update', $records['siteSetting']));
        $this->assertFalse(Gate::forUser($editor)->allows('viewAny', TeamMember::class));
        $this->assertFalse(Gate::forUser($editor)->allows('update', $records['teamMember']));

        $this->assertTrue(Gate::forUser($editor)->allows('update', $records['catalogItem']));
        $this->assertTrue(Gate::forUser($editor)->allows('update', $records['catalogCategory']));
        $this->assertFalse(Gate::forUser($editor)->allows('delete', $records['catalogItem']));
        $this->assertFalse(Gate::forUser($editor)->allows('delete', $records['catalogCategory']));
    }

    public function test_member_has_no_admin_panel_permissions(): void
    {
        $member = $this->userWithRole(User::ROLE_MEMBER);
        $records = $this->records();

        $this->assertFalse(Gate::forUser($member)->allows('viewAny', Project::class));
        $this->assertFalse(Gate::forUser($member)->allows('viewAny', Inquiry::class));
        $this->assertFalse(Gate::forUser($member)->allows('viewAny', SiteSetting::class));
        $this->assertFalse(Gate::forUser($member)->allows('update', $records['project']));
        $this->assertFalse($member->canAccessPanel(filament()->getPanel('admin')));
    }

    public function test_filament_resources_follow_the_policies(): void
    {
        $records = $this->records();

        $admin = $this->userWithRole(User::ROLE_ADMIN);
        $this->actingAs($admin);
        $this->assertTrue(ProjectResource::canAccess());
        $this->assertTrue(ProjectResource::canDelete($records['project']));
        $this->assertTrue(SiteSettingResource::canAccess());
        $this->assertTrue(TeamMemberResource::canAccess());
        $this->assertTrue(CatalogItemResource::canAccess());
        $this->assertTrue(CatalogCategoryResource::canAccess());

        $editor = $this->userWithRole(User::ROLE_EDITOR);
        $this->actingAs($editor);
        $this->assertTrue(ProjectResource::canAccess());
        $this->assertFalse(ProjectResource::canDelete($records['project']));
        $this->assertFalse(ProjectResource::canDeleteAny());
        $this->assertTrue(ServiceResource::canEdit($records['service']));
        $this->assertTrue(InquiryResource::canEdit($records['inquiry']));
        $this->assertFalse(SiteSettingResource::canAccess());
        $this->assertFalse(TeamMemberResource::canAccess());
        $this->assertTrue(CatalogItemResource::canAccess());
        $this->assertTrue(CatalogCategoryResource::canAccess());
        $this->assertFalse(CatalogItemResource::canDelete($records['catalogItem']));
        $this->assertFalse(CatalogCategoryResource::canDelete($records['catalogCategory']));
    }
}
