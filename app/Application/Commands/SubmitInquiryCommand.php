<?php

namespace App\Application\Commands;

use App\Application\DTOs\SubmitInquiryData;

final readonly class SubmitInquiryCommand
{
    public function __construct(
        public SubmitInquiryData $data,
    ) {}
}
