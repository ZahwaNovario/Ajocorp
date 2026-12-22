<?php

namespace App\Domain\StateMachines;

use App\Domain\Enums\InquiryStatus;
use App\Domain\Exceptions\InvalidStatusTransitionException;

final class InquiryStatusTransition
{
    public function canTransition(InquiryStatus $from, InquiryStatus $to): bool
    {
        if ($from === $to) {
            return true;
        }

        return match ($from) {
            InquiryStatus::New => in_array($to, [InquiryStatus::Reviewed, InquiryStatus::Contacted, InquiryStatus::Closed], true),
            InquiryStatus::Reviewed => in_array($to, [InquiryStatus::Contacted, InquiryStatus::Closed], true),
            InquiryStatus::Contacted => in_array($to, [InquiryStatus::Reviewed, InquiryStatus::Closed], true),
            InquiryStatus::Closed => $to === InquiryStatus::Reviewed,
        };
    }

    public function assertCanTransition(InquiryStatus $from, InquiryStatus $to): void
    {
        if (! $this->canTransition($from, $to)) {
            throw new InvalidStatusTransitionException(
                sprintf('Inquiry status cannot transition from [%s] to [%s].', $from->value, $to->value)
            );
        }
    }
}
