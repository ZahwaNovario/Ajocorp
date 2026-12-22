<?php

namespace App\Application\DTOs;

final readonly class SubmitInquiryData
{
    public function __construct(
        public string $name,
        public string $email,
        public ?string $contactInfo,
        public ?int $serviceId,
        public string $projectBrief,
        public ?string $budgetRange,
    ) {}
}
