<?php

namespace Tests\Feature\Security;

use App\Models\Inquiry;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class InquirySecurityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Ayu Lestari',
            'email' => 'ayu@example.com',
            'contact_info' => '08123456789',
            'project_brief' => 'We need a company profile site with a project inquiry form.',
            'budget_range' => '10-20 million IDR',
        ], $overrides);
    }

    public function test_guest_can_submit_a_valid_inquiry_and_internal_fields_are_ignored(): void
    {
        $response = $this->post(route('inquiries.store'), $this->validPayload([
            'status' => 'approved',
            'role' => 'admin',
        ]));

        $response->assertRedirect(route('inquiries.create'));
        $response->assertSessionHas('status');

        $this->assertDatabaseCount('inquiries', 1);

        $inquiry = Inquiry::query()->firstOrFail();

        $this->assertSame('Ayu Lestari', $inquiry->name);
        $this->assertSame('new', $inquiry->status);
    }

    public function test_inquiry_form_has_csrf_protection_and_escapes_output(): void
    {
        $this->from(route('inquiries.create'))
            ->post(route('inquiries.store'), $this->validPayload([
                'email' => 'not-an-email',
                'name' => '<script>alert("xss")</script>',
            ]))
            ->assertRedirect(route('inquiries.create'))
            ->assertSessionHasErrors('email');

        $page = $this->get(route('inquiries.create'));

        $page->assertOk();
        $page->assertSee('name="_token"', false);
        $page->assertDontSee('<script>alert("xss")</script>', false);
    }

    public function test_inquiry_input_is_sanitized_before_storage(): void
    {
        $this->post(route('inquiries.store'), $this->validPayload([
            'name' => '  <b>Ayu</b>   Lestari  ',
            'project_brief' => '<script>alert(1)</script> Build a small portal with a contact form.',
        ]))->assertSessionHasNoErrors();

        $inquiry = Inquiry::query()->firstOrFail();

        $this->assertSame('Ayu Lestari', $inquiry->name);
        $this->assertStringNotContainsString('<script>', $inquiry->project_brief);
    }

    public function test_inquiry_validation_rejects_inactive_services_and_missing_fields(): void
    {
        $inactiveService = Service::query()->create([
            'title' => 'Old Service',
            'slug' => 'old-service',
            'summary' => 'Archived service.',
            'deliverables' => [],
            'sort_order' => 1,
            'is_active' => false,
        ]);

        $this->post(route('inquiries.store'), $this->validPayload([
            'email' => 'not-an-email',
            'service_id' => $inactiveService->id,
            'project_brief' => '',
        ]))->assertSessionHasErrors(['email', 'service_id', 'project_brief']);

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_inquiry_submissions_are_rate_limited_to_five_per_minute(): void
    {
        for ($iteration = 0; $iteration < 5; $iteration++) {
            $this->post(route('inquiries.store'), $this->validPayload([
                'email' => "visitor{$iteration}@example.com",
            ]))->assertRedirect(route('inquiries.create'));
        }

        $this->assertDatabaseCount('inquiries', 5);

        $this->post(route('inquiries.store'), $this->validPayload([
            'email' => 'blocked@example.com',
        ]))->assertStatus(429);

        $this->assertDatabaseCount('inquiries', 5);
    }

    public function test_turnstile_widget_is_hidden_when_keys_are_not_configured(): void
    {
        $this->get(route('inquiries.create'))
            ->assertOk()
            ->assertDontSee('challenges.cloudflare.com/turnstile', false);
    }

    public function test_turnstile_is_required_and_verified_when_configured(): void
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

        $this->get(route('inquiries.create'))
            ->assertOk()
            ->assertSee('challenges.cloudflare.com/turnstile', false)
            ->assertSee('name="turnstile_token"', false);

        $this->post(route('inquiries.store'), $this->validPayload())
            ->assertSessionHasErrors('turnstile_token');

        $this->assertDatabaseCount('inquiries', 0);

        $this->post(route('inquiries.store'), $this->validPayload([
            'turnstile_token' => 'valid-token',
        ]))->assertSessionHasNoErrors();

        $this->assertDatabaseCount('inquiries', 1);

        Http::assertSent(fn ($request): bool => str_contains($request->url(), '1.1.1.1')
            && $request['secret'] === 'test-secret-key'
            && $request['response'] === 'valid-token');
    }

    public function test_turnstile_failure_blocks_submission(): void
    {
        config([
            'services.turnstile.site_key' => 'test-site-key',
            'services.turnstile.secret_key' => 'test-secret-key',
            'services.turnstile.verify_url' => 'https://1.1.1.1/turnstile/v0/siteverify',
        ]);

        Http::fake([
            '1.1.1.1/*' => Http::response(['success' => false]),
        ]);

        $this->post(route('inquiries.store'), $this->validPayload([
            'turnstile_token' => 'invalid-token',
        ]))->assertSessionHasErrors('turnstile_token');

        $this->assertDatabaseCount('inquiries', 0);
    }
}
