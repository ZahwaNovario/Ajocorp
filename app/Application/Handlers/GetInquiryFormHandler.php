<?php

namespace App\Application\Handlers;

use App\Application\Contracts\ServiceRepository;
use App\Application\DTOs\TurnstileConfigData;
use App\Domain\Contracts\SiteSettingReader;
use App\Domain\Contracts\TurnstileGateway;
use App\Domain\ValueObjects\Slug;

final readonly class GetInquiryFormHandler
{
    public function __construct(
        private SiteSettingReader $settings,
        private ServiceRepository $services,
        private TurnstileGateway $turnstile,
    ) {}

    /**
     * @return array{
     *     settings: array<string, string>,
     *     services: \Illuminate\Database\Eloquent\Collection<int, \App\Models\Service>,
     *     selectedServiceId: ?int,
     *     turnstile: array{enabled: bool, site_key: ?string}
     * }
     */
    public function handle(?string $preselectedServiceSlug = null): array
    {
        $services = $this->services->activeOrdered();
        $selectedServiceId = null;

        if (is_string($preselectedServiceSlug) && Slug::isValid($preselectedServiceSlug)) {
            $slug = Slug::fromString($preselectedServiceSlug)->value;
            $matched = $services->firstWhere('slug', $slug);
            $selectedServiceId = $matched?->id;
        }

        return [
            'settings' => $this->settings->allMap(),
            'services' => $services,
            'selectedServiceId' => $selectedServiceId,
            'turnstile' => (new TurnstileConfigData(
                enabled: $this->turnstile->enabled(),
                siteKey: $this->turnstile->siteKey(),
            ))->toArray(),
        ];
    }
}
