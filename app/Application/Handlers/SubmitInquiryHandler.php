<?php

namespace App\Application\Handlers;

use App\Application\Contracts\InquiryRepository;
use App\Application\Commands\SubmitInquiryCommand;
use App\Models\Inquiry;

final readonly class SubmitInquiryHandler
{
    public function __construct(
        private InquiryRepository $inquiries,
    ) {}

    public function handle(SubmitInquiryCommand $command): Inquiry
    {
        $dto = $command->data;

        return $this->inquiries->createNew([
            'name' => $dto->name,
            'email' => $dto->email,
            'contact_info' => $dto->contactInfo,
            'service_id' => $dto->serviceId,
            'project_brief' => $dto->projectBrief,
            'budget_range' => $dto->budgetRange,
        ]);
    }
}
