<?php

namespace App\Models;

use App\Domain\Enums\ProjectStatus;
use App\Domain\Specifications\ProjectVisibilitySpecification;
use App\Domain\ValueObjects\SafeUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    public const PUBLIC_STATUSES = [
        ProjectStatus::Completed->value,
        ProjectStatus::InProgress->value,
        ProjectStatus::ComingSoon->value,
    ];

    protected $fillable = [
        'title',
        'slug',
        'client_name',
        'summary',
        'challenge',
        'solution',
        'tech_stack',
        'live_url',
        'repo_url',
        'thumbnail_path',
        'status',
        'is_featured',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'tech_stack' => 'array',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'project_service')
            ->withPivot(['sort_order'])
            ->withTimestamps()
            ->orderBy('project_service.sort_order')
            ->orderBy('services.sort_order');
    }

    public function teamMembers(): BelongsToMany
    {
        return $this->belongsToMany(TeamMember::class, 'project_team_member')
            ->withPivot(['role_on_project', 'sort_order'])
            ->withTimestamps()
            ->orderBy('project_team_member.sort_order')
            ->orderBy('team_members.sort_order');
    }

    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query->whereIn('status', self::PUBLIC_STATUSES);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->latest('id');
    }

    public function isPubliclyVisible(): bool
    {
        return app(ProjectVisibilitySpecification::class)->isSatisfiedByStatus($this->status);
    }

    public function safeLiveUrl(): ?string
    {
        return SafeUrl::tryFrom($this->live_url)?->value;
    }

    public function safeRepoUrl(): ?string
    {
        return SafeUrl::tryFrom($this->repo_url)?->value;
    }

    public function thumbnailUrl(): ?string
    {
        if (! is_string($this->thumbnail_path) || trim($this->thumbnail_path) === '') {
            return null;
        }

        if (str_starts_with($this->thumbnail_path, 'http://') || str_starts_with($this->thumbnail_path, 'https://')) {
            return SafeUrl::tryFrom($this->thumbnail_path)?->value;
        }

        return asset('storage/'.ltrim($this->thumbnail_path, '/'));
    }
}
