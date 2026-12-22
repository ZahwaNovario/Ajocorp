<?php

namespace App\Domain\Specifications;

use App\Domain\Enums\ProjectStatus;

final class ProjectVisibilitySpecification
{
    public function isSatisfiedByStatus(ProjectStatus|string|null $status): bool
    {
        if ($status instanceof ProjectStatus) {
            return $status->isPubliclyVisible();
        }

        if (! is_string($status)) {
            return false;
        }

        $resolved = ProjectStatus::tryFrom($status);

        return $resolved !== null && $resolved->isPubliclyVisible();
    }

    /**
     * @return list<string>
     */
    public function allowedStatusValues(): array
    {
        return ProjectStatus::publicValues();
    }
}
