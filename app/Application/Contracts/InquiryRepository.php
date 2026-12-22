<?php

namespace App\Application\Contracts;

use App\Domain\Enums\InquiryStatus;
use App\Models\Inquiry;

interface InquiryRepository
{
    /**
     * @param  array{name: string, email: string, contact_info: ?string, service_id: ?int, project_brief: string, budget_range: ?string}  $attributes
     */
    public function createNew(array $attributes): Inquiry;

    public function transitionStatus(Inquiry $inquiry, InquiryStatus $targetStatus): Inquiry;
}
