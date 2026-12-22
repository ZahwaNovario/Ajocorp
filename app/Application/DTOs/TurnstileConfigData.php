<?php

namespace App\Application\DTOs;

final readonly class TurnstileConfigData
{
    public function __construct(
        public bool $enabled,
        public ?string $siteKey,
    ) {}

    /**
     * @return array{enabled: bool, site_key: ?string}
     */
    public function toArray(): array
    {
        return [
            'enabled' => $this->enabled,
            'site_key' => $this->siteKey,
        ];
    }
}
