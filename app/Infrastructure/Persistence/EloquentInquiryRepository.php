<?php

namespace App\Infrastructure\Persistence;

use App\Application\Contracts\InquiryRepository;
use App\Domain\Enums\InquiryStatus;
use App\Domain\StateMachines\InquiryStatusTransition;
use App\Models\Inquiry;

final readonly class EloquentInquiryRepository implements InquiryRepository
{
    public function __construct(
        private InquiryStatusTransition $transitions,
    ) {}

    public function createNew(array $attributes): Inquiry
    {
        $attributes['status'] = InquiryStatus::New->value;

        return Inquiry::query()->create($attributes);
    }

    public function transitionStatus(Inquiry $inquiry, InquiryStatus $targetStatus): Inquiry
    {
        $this->transitions->assertCanTransition($inquiry->statusEnum(), $targetStatus);

        $inquiry->status = $targetStatus->value;
        $inquiry->save();

        return $inquiry->refresh();
    }
}
