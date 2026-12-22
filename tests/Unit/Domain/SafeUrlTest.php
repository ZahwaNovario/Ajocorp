<?php

namespace Tests\Unit\Domain;

use App\Domain\Exceptions\UnsafeExternalUrlException;
use App\Domain\ValueObjects\SafeUrl;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class SafeUrlTest extends TestCase
{
    public function test_accepts_public_https_endpoint_with_public_dns_resolution(): void
    {
        $url = SafeUrl::fromString('https://challenges.cloudflare.com/turnstile/v0/siteverify')
            ->assertSafeExternalEndpoint(static fn (string $host): array => ['104.16.132.229', '104.16.133.229']);

        $this->assertSame('https', $url->scheme);
        $this->assertSame('challenges.cloudflare.com', $url->host);
    }

    #[DataProvider('unsafeUrlProvider')]
    public function test_rejects_non_http_schemes_credentials_and_local_or_private_targets(string $url): void
    {
        $this->expectException(UnsafeExternalUrlException::class);

        SafeUrl::fromString($url)->assertSafeExternalEndpoint(static fn (string $host): array => ['104.16.132.229']);
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function unsafeUrlProvider(): array
    {
        return [
            'file scheme' => ['file:///etc/passwd'],
            'ftp scheme' => ['ftp://files.example.com/a'],
            'gopher scheme' => ['gopher://127.0.0.1:70/_'],
            'javascript scheme' => ['javascript:alert(1)'],
            'embedded credentials' => ['https://user:secret@challenges.cloudflare.com/verify'],
            'localhost' => ['http://localhost/admin'],
            'subdomain localhost' => ['http://api.localhost/admin'],
            'dot local' => ['http://redis.local/status'],
            'cloud metadata host' => ['http://metadata.google.internal/computeMetadata/v1/'],
            'ipv4 loopback' => ['http://127.0.0.1:8080/internal'],
            'ipv4 short loopback' => ['http://127.1/secret'],
            'ipv4 decimal loopback' => ['http://2130706433/secret'],
            'ipv4 hex loopback' => ['http://0x7f000001/secret'],
            'unspecified ipv4' => ['http://0.0.0.0/'],
            'private 10.x' => ['http://10.0.0.5/api'],
            'private 172.16.x' => ['http://172.16.1.9/api'],
            'private 192.168.x' => ['http://192.168.1.10/router'],
            'aws link-local metadata' => ['http://169.254.169.254/latest/meta-data/'],
            'cgnat 100.64.x' => ['http://100.64.0.1/internal'],
            'ipv6 loopback' => ['http://[::1]:8000/'],
            'ipv6 mapped ipv4 loopback' => ['http://[::ffff:127.0.0.1]/'],
            'ipv6 mapped private' => ['http://[::ffff:10.0.0.1]/'],
            'ipv6 link local' => ['http://[fe80::1]/'],
            'ipv6 unique local' => ['http://[fc00::1]/'],
            'ipv6 documentation' => ['http://[2001:db8::1]/'],
        ];
    }

    public function test_rejects_hostname_resolving_to_private_or_loopback_ip(): void
    {
        $this->expectException(UnsafeExternalUrlException::class);

        SafeUrl::fromString('https://rebind.example.com/verify')
            ->assertSafeExternalEndpoint(static fn (string $host): array => ['104.16.132.229', '127.0.0.1']);
    }

    public function test_rejects_unresolvable_hostname(): void
    {
        $this->expectException(UnsafeExternalUrlException::class);

        SafeUrl::fromString('https://does-not-exist.example.invalid/verify')
            ->assertSafeExternalEndpoint(static fn (string $host): array => []);
    }

    public function test_try_from_returns_null_for_unsafe_or_empty_urls(): void
    {
        $this->assertNull(SafeUrl::tryFrom(null));
        $this->assertNull(SafeUrl::tryFrom('   '));
        $this->assertNull(SafeUrl::tryFrom('javascript:alert(1)'));
        $this->assertSame('https://ajocorp.id', SafeUrl::tryFrom('https://ajocorp.id')?->value);
    }
}
