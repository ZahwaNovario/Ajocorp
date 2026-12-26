<?php

namespace App\Models;

use App\Domain\Enums\CatalogStatus;
use App\Domain\Specifications\CatalogVisibilitySpecification;
use App\Domain\ValueObjects\SafeUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CatalogItem extends Model
{
    public const PUBLIC_STATUSES = [
        CatalogStatus::Published->value,
        CatalogStatus::ComingSoon->value,
    ];

    protected $fillable = [
        'catalog_category_id',
        'service_id',
        'title',
        'slug',
        'summary',
        'description',
        'features',
        'tech_stack',
        'starting_price',
        'demo_url',
        'thumbnail_path',
        'preview_key',
        'status',
        'is_featured',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'tech_stack' => 'array',
            'starting_price' => 'integer',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(CatalogCategory::class, 'catalog_category_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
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
        return app(CatalogVisibilitySpecification::class)->isSatisfiedByStatus($this->status);
    }

    public function safeDemoUrl(): ?string
    {
        return SafeUrl::tryFrom($this->demo_url)?->value;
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

    /**
     * @return array{label: string, view: string}|null
     */
    public function previewConfig(): ?array
    {
        if (! is_string($this->preview_key) || trim($this->preview_key) === '') {
            return null;
        }

        $preview = config('catalog.previews.'.$this->preview_key);

        if (! is_array($preview) || ! is_string($preview['view'] ?? null) || ! is_string($preview['label'] ?? null)) {
            return null;
        }

        return [
            'label' => $preview['label'],
            'view' => $preview['view'],
        ];
    }

    public function hasPreview(): bool
    {
        return $this->previewConfig() !== null && view()->exists($this->previewConfig()['view']);
    }

    public function formattedStartingPrice(): ?string
    {
        if ($this->starting_price === null) {
            return null;
        }

        return 'Rp '.number_format((int) $this->starting_price, 0, ',', '.');
    }
}
