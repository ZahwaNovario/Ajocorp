<?php

namespace App\Application\Handlers;

use App\Application\Contracts\CatalogItemRepository;
use App\Application\Queries\ShowCatalogQuery;
use App\Domain\Contracts\SiteSettingReader;
use App\Domain\Specifications\CatalogVisibilitySpecification;
use App\Models\CatalogItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

final readonly class ShowCatalogHandler
{
    public function __construct(
        private SiteSettingReader $settings,
        private CatalogItemRepository $items,
        private CatalogVisibilitySpecification $visibility,
    ) {}

    /**
     * @return array{
     *     settings: array<string, string>,
     *     item: CatalogItem,
     *     relatedItems: Collection<int, CatalogItem>
     * }
     *
     * @throws HttpException
     */
    public function handle(ShowCatalogQuery $query): array
    {
        if (! $this->visibility->isSatisfiedByStatus($query->item->status)) {
            throw new HttpException(Response::HTTP_NOT_FOUND);
        }

        $item = $this->items->loadDetailRelations($query->item);

        return [
            'settings' => $this->settings->allMap(),
            'item' => $item,
            'relatedItems' => $this->items->relatedPublic($item),
        ];
    }
}
