<?php

namespace App\Models;

use App\Domain\ValueObjects\SafeUrl;
use App\Infrastructure\Observers\TeamMemberObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Cache;

#[ObservedBy(TeamMemberObserver::class)]
class TeamMember extends Model
{
    public const ORDERED_CACHE_KEY = 'ajocorp.team_members.ordered.rows.v2';

    protected $fillable = [
        'name',
        'role',
        'bio',
        'avatar_path',
        'github_url',
        'linkedin_url',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_team_member')
            ->withPivot(['role_on_project', 'sort_order'])
            ->withTimestamps()
            ->orderBy('projects.sort_order');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function avatarUrl(): ?string
    {
        if (! is_string($this->avatar_path) || trim($this->avatar_path) === '') {
            return null;
        }

        if (str_starts_with($this->avatar_path, 'http://') || str_starts_with($this->avatar_path, 'https://')) {
            return SafeUrl::tryFrom($this->avatar_path)?->value;
        }

        return asset('storage/'.ltrim($this->avatar_path, '/'));
    }

    public function safeGithubUrl(): ?string
    {
        return SafeUrl::tryFrom($this->github_url)?->value;
    }

    public function safeLinkedinUrl(): ?string
    {
        return SafeUrl::tryFrom($this->linkedin_url)?->value;
    }

    public static function flushCache(): void
    {
        Cache::forget(self::ORDERED_CACHE_KEY);
    }
}
