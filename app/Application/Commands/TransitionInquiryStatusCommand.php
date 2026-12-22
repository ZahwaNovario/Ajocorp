<?php

namespace App\Application\Commands;

use App\Domain\Enums\InquiryStatus;

final readonly class TransitionInquiryStatusCommand
{
    public function __construct(
        public int $inquiryId,
        public InquiryStatus $targetStatus,
    ) {}
}
