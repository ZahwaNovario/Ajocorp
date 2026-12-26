<?php

namespace App\Infrastructure\Persistence;

use App\Application\Contracts\CatalogItemRepository;
use App\Domain\Specifications\CatalogVisibilitySpecification;
use App\Models\CatalogItem;
use Illuminate\Database\Eloquent\Collection;

final readonly class EloquentCatalogItemRepository implements CatalogItemRepository
{
    public function __construct(
        private CatalogVisibilitySpecification $visibility,
    ) {}

    public function publicCatalog(?string $categorySlug = null): Collection
    {
        $query = CatalogItem::query()
            ->publiclyVisible()
            ->with([
                'category:id,name,slug',
                'service:id,title,slug',
            ])
            ->ordered();

        if ($categorySlug !== null) {
            $query->whereHas('category', static function ($relation) use ($categorySlug): void {
                $relation->where('slug', $categorySlug)->where('is_active', true);
            });
        }

        return $query->get();
    }

    public function relatedPublic(CatalogItem $item, int $limit = 3): Collection
    {
        if (! $this->visibility->isSatisfiedByStatus($item->status)) {
            return new Collection;
        }

        $query = CatalogItem::query()
            ->publiclyVisible()
            ->whereKeyNot($item->getKey())
            ->with([
                'category:id,name,slug',
                'service:id,title,slug',
            ])
            ->ordered();

        if ($item->catalog_category_id !== null) {
            $query->where('catalog_category_id', $item->catalog_category_id);
        }

        return $query->limit($limit)->get();
    }

    public function loadDetailRelations(CatalogItem $item): CatalogItem
    {
        if (! $this->visibility->isSatisfiedByStatus($item->status)) {
            return $item;
        }

        $item->load([
            'category:id,name,slug,description',
            'service:id,title,slug,summary',
        ]);

        return $item;
    }
}
