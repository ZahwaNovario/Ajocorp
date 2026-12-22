<?php

namespace App\Application\Contracts;

use App\Models\Service;
use Illuminate\Database\Eloquent\Collection;

interface ServiceRepository
{
    /**
     * Cached list of active services ordered by sort_order.
     *
     * @return Collection<int, Service>
     */
    public function activeOrdered(): Collection;

    public function flushCache(): void;
}
