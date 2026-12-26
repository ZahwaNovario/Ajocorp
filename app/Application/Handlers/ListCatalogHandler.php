<?php

namespace App\Application\Handlers;

use App\Application\Contracts\CatalogCategoryRepository;
use App\Application\Contracts\CatalogItemRepository;
use App\Application\Queries\ListCatalogQuery;
use App\Domain\Contracts\SiteSettingReader;
use App\Domain\ValueObjects\Slug;
use App\Models\CatalogCategory;
use App\Models\CatalogItem;
use Illuminate\Database\Eloquent\Collection;

final readonly class ListCatalogHandler
{
    public function __construct(
        private SiteSettingReader $settings,
        private CatalogCategoryRepository $categories,
        private CatalogItemRepository $items,
    ) {}

    /**
     * @return array{
     *     settings: array<string, string>,
     *     categories: Collection<int, CatalogCategory>,
     *     items: Collection<int, CatalogItem>,
     *     activeCategorySlug: ?string
     * }
     */
    public function handle(ListCatalogQuery $query): array
    {
        $validatedSlug = null;

        if (is_string($query->categorySlug) && Slug::isValid($query->categorySlug)) {
            $validatedSlug = Slug::fromString($query->categorySlug)->value;
        }

        return [
            'settings' => $this->settings->allMap(),
            'categories' => $this->categories->activeOrdered(),
            'items' => $this->items->publicCatalog($validatedSlug),
            'activeCategorySlug' => $validatedSlug,
        ];
    }
}
