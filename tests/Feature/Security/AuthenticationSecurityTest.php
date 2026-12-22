<?php

namespace Tests\Feature\Security;

use App\Filament\Pages\Auth\Login;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Tests\TestCase;

class AuthenticationSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_renders_without_external_cdn_or_font_requests(): void
    {
        $response = $this->get(route('filament.admin.auth.login'));

        $response->assertOk();
        $response->assertDontSee('cdnjs.cloudflare.com', false);
        $response->assertDontSee('fonts.bunny.net', false);
        $response->assertDontSee('fonts.googleapis.com', false);
    }

    public function test_admin_can_log_in_with_email(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'password' => 'secret-password',
        ]);

        Livewire::test(Login::class)
            ->set('identity', $user->email)
            ->set('password', 'secret-password')
            ->call('authenticate')
            ->assertHasNoErrors();

        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_can_log_in_with_username(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'username' => 'studio.admin',
            'password' => 'secret-password',
        ]);

        Livewire::test(Login::class)
            ->set('identity', 'studio.admin')
            ->set('password', 'secret-password')
            ->call('authenticate')
            ->assertHasNoErrors();

        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'password' => 'secret-password',
        ]);

        Livewire::test(Login::class)
            ->set('identity', $user->email)
            ->set('password', 'not-the-password')
            ->call('authenticate')
            ->assertHasErrors('identity');

        $this->assertGuest();
    }

    public function test_magic_link_requires_a_valid_signature_and_only_works_once(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ADMIN]);

        // Unsigned request is refused.
        $this->get(route('magic.login', ['user' => $user->id, 'n' => 'nope']))->assertForbidden();

        $nonce = 'test-nonce-'.bin2hex(random_bytes(4));
        Cache::put('magic:'.$nonce, $user->id, 600);

        $signed = URL::temporarySignedRoute('magic.login', now()->addMinutes(10), ['user' => $user->id, 'n' => $nonce]);

        $this->get($signed)->assertRedirect();
        $this->assertAuthenticatedAs($user);

        auth()->logout();

        // Same link again: the nonce was consumed.
        $this->get($signed)->assertForbidden();
    }

    public function test_qr_sign_in_requires_approval_by_an_authenticated_operator(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $token = 'qr-token-'.bin2hex(random_bytes(4));

        Cache::put('qr:'.$token, ['status' => 'pending', 'ua' => 'test', 'ip' => '127.0.0.1'], 120);

        // A pending QR token is not enough to log in.
        $this->get(route('qr.approve', ['t' => $token]))->assertRedirect(route('login'));

        $this->actingAs($admin)
            ->post(route('qr.confirm'), ['t' => $token])
            ->assertOk();

        $this->assertSame('approved', Cache::get('qr:'.$token)['status']);
        $this->assertSame($admin->id, Cache::get('qr:'.$token)['user']);

        auth()->logout();

        Livewire::test(Login::class)
            ->set('qrToken', $token)
            ->call('checkQr');

        $this->assertAuthenticatedAs($admin);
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
