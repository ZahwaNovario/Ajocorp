<?php

namespace App\Domain\Contracts;

interface TurnstileGateway
{
    public function enabled(): bool;

    public function siteKey(): ?string;

    public function verify(?string $token, ?string $ip = null): bool;
}
