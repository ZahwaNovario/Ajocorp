<?php

namespace App\Domain\Specifications;

use App\Domain\Enums\CatalogStatus;

final class CatalogVisibilitySpecification
{
    public function isSatisfiedByStatus(CatalogStatus|string|null $status): bool
    {
        if ($status instanceof CatalogStatus) {
            return $status->isPubliclyVisible();
        }

        if (! is_string($status)) {
            return false;
        }

        $resolved = CatalogStatus::tryFrom($status);

        return $resolved !== null && $resolved->isPubliclyVisible();
    }

    /**
     * @return list<string>
     */
    public function allowedStatusValues(): array
    {
        return CatalogStatus::publicValues();
    }
}
