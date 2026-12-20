<?php

namespace Tests\Feature\Security;

use App\Filament\Pages\Login;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class AuthenticationSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_renders_without_turnstile_when_not_configured(): void
    {
        $this->get(route('filament.admin.auth.login'))
            ->assertOk()
            ->assertDontSee('challenges.cloudflare.com/turnstile', false);
    }

    public function test_admin_login_page_renders_turnstile_when_configured(): void
    {
        config([
            'services.turnstile.site_key' => 'test-site-key',
            'services.turnstile.secret_key' => 'test-secret-key',
        ]);

        $this->get(route('filament.admin.auth.login'))
            ->assertOk()
            ->assertSee('challenges.cloudflare.com/turnstile', false);
    }

    public function test_admin_can_log_in_without_turnstile_configured(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'password' => 'secret-password',
        ]);

        Livewire::test(Login::class)
            ->set('data.email', $user->email)
            ->set('data.password', 'secret-password')
            ->call('authenticate')
            ->assertHasNoFormErrors();

        $this->assertAuthenticatedAs($user);
    }

    public function test_panel_access_is_limited_to_admin_and_editor_roles(): void
    {
        $panel = filament()->getPanel('admin');

        $this->assertTrue(User::factory()->create(['role' => User::ROLE_ADMIN])->canAccessPanel($panel));
        $this->assertTrue(User::factory()->create(['role' => User::ROLE_EDITOR])->canAccessPanel($panel));
        $this->assertFalse(User::factory()->create(['role' => User::ROLE_MEMBER])->canAccessPanel($panel));
    }

    public function test_multi_factor_secret_is_encrypted_at_rest_and_hidden_from_serialization(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $user->saveAppAuthenticationSecret('super-secret-totp-key');

        $rawSecret = DB::table('users')->where('id', $user->id)->value('app_authentication_secret');

        $this->assertNotSame('super-secret-totp-key', $rawSecret);
        $this->assertArrayNotHasKey('app_authentication_secret', $user->fresh()->toArray());
        $this->assertArrayNotHasKey('app_authentication_recovery_codes', $user->fresh()->toArray());
    }
}
