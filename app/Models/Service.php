<?php

namespace App\Models;

use App\Infrastructure\Observers\ServiceObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

#[ObservedBy(ServiceObserver::class)]
class Service extends Model
{
    public const ACTIVE_CACHE_KEY = 'ajocorp.services.active.rows.v2';

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'deliverables',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'deliverables' => 'array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_service')
            ->withPivot(['sort_order'])
            ->withTimestamps()
            ->orderBy('projects.sort_order');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public static function flushCache(): void
    {
        Cache::forget(self::ACTIVE_CACHE_KEY);
    }
}
