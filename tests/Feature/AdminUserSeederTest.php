<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_seeder_skips_creation_when_credentials_are_not_configured(): void
    {
        config()->set('admin.email', null);
        config()->set('admin.password', null);

        $this->seed(AdminUserSeeder::class);

        $this->assertSame(0, User::query()->count());
    }

    public function test_admin_seeder_creates_verified_panel_admin_idempotently_from_config(): void
    {
        $generatedSecret = bin2hex(random_bytes(12));

        config()->set('admin.name', 'Studio Admin');
        config()->set('admin.email', 'admin@ajocorp.test');
        config()->set('admin.password', $generatedSecret);

        $this->seed(AdminUserSeeder::class);
        $this->seed(AdminUserSeeder::class);

        $this->assertSame(1, User::query()->count());

        $admin = User::query()->where('email', 'admin@ajocorp.test')->firstOrFail();

        $this->assertSame('Studio Admin', $admin->name);
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertTrue($admin->isAdmin());
        $this->assertNotNull($admin->email_verified_at);
        $this->assertTrue(Hash::check($generatedSecret, $admin->password));

        $panel = \Filament\Facades\Filament::getPanel('admin');
        $this->assertTrue($admin->canAccessPanel($panel));
    }
}
