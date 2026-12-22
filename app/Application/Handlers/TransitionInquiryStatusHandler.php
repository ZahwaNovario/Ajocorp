<?php

namespace App\Application\Handlers;

use App\Application\Contracts\InquiryRepository;
use App\Application\Commands\TransitionInquiryStatusCommand;
use App\Models\Inquiry;

final readonly class TransitionInquiryStatusHandler
{
    public function __construct(
        private InquiryRepository $inquiries,
    ) {}

    public function handle(TransitionInquiryStatusCommand $command): Inquiry
    {
        $inquiry = Inquiry::query()->findOrFail($command->inquiryId);

        return $this->inquiries->transitionStatus($inquiry, $command->targetStatus);
    }
}
