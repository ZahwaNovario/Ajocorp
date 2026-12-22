<?php

namespace App\Services;

use App\Domain\Contracts\TurnstileGateway;
use App\Domain\ValueObjects\SafeUrl;
use Illuminate\Support\Facades\Http;
use Throwable;

class TurnstileVerifier implements TurnstileGateway
{
    /** @var (callable(string): list<string>)|null */
    private $hostResolver;

    /**
     * @param  (callable(string): list<string>)|null  $hostResolver
     */
    public function __construct(?callable $hostResolver = null)
    {
        $this->hostResolver = $hostResolver;
    }

    public function enabled(): bool
    {
        return filled(config('services.turnstile.site_key'))
            && filled(config('services.turnstile.secret_key'));
    }

    public function siteKey(): ?string
    {
        $key = config('services.turnstile.site_key');

        return is_string($key) && $key !== '' ? $key : null;
    }

    public function verify(?string $token, ?string $ip = null): bool
    {
        if (! $this->enabled()) {
            return true;
        }

        if (blank($token)) {
            return false;
        }

        $verifyUrl = config('services.turnstile.verify_url');

        if (! is_string($verifyUrl) || trim($verifyUrl) === '') {
            return false;
        }

        try {
            $safeUrl = SafeUrl::fromString($verifyUrl)
                ->assertSafeExternalEndpoint($this->hostResolver);

            $response = Http::asForm()
                ->connectTimeout(3)
                ->timeout(5)
                ->post($safeUrl->value, array_filter([
                    'secret' => config('services.turnstile.secret_key'),
                    'response' => $token,
                    'remoteip' => $ip,
                ]));

            return $response->successful() && $response->json('success') === true;
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }
    }
}
