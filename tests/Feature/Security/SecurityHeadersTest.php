<?php

namespace Tests\Feature\Security;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    use RefreshDatabase;

    public function test_baseline_security_headers_are_sent_in_local_and_testing_environments(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy');
        $response->assertHeaderMissing('Strict-Transport-Security');
        $response->assertHeaderMissing('Content-Security-Policy');
    }

    public function test_production_enables_content_security_policy_and_hsts_on_secure_requests(): void
    {
        $this->app['env'] = 'production';

        $response = $this->get('https://localhost/');

        $response->assertOk();

        $csp = $response->headers->get('Content-Security-Policy');

        $this->assertNotNull($csp);
        $this->assertStringContainsString("default-src 'self'", $csp);
        $this->assertStringContainsString('nonce-', $csp);
        $this->assertStringContainsString("frame-ancestors 'none'", $csp);
        $response->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
    }

    public function test_production_redirects_insecure_requests_to_https(): void
    {
        $this->app['env'] = 'production';

        $response = $this->get('http://localhost/');

        $response->assertStatus(301);
        $this->assertStringStartsWith('https://', $response->headers->get('Location') ?? '');
    }
}
