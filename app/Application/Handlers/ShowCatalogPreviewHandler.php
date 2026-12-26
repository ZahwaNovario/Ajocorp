<?php

namespace App\Application\Handlers;

use App\Application\Contracts\CatalogItemRepository;
use App\Domain\Specifications\CatalogVisibilitySpecification;
use App\Models\CatalogItem;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

final readonly class ShowCatalogPreviewHandler
{
    public function __construct(
        private CatalogItemRepository $items,
        private CatalogVisibilitySpecification $visibility,
    ) {}

    /**
     * @return array{
     *     item: CatalogItem,
     *     previewView: string,
     *     previewLabel: string
     * }
     *
     * @throws HttpException
     */
    public function handle(CatalogItem $item): array
    {
        if (! $this->visibility->isSatisfiedByStatus($item->status)) {
            throw new HttpException(Response::HTTP_NOT_FOUND);
        }

        $preview = $item->previewConfig();

        if ($preview === null || ! view()->exists($preview['view'])) {
            throw new HttpException(Response::HTTP_NOT_FOUND);
        }

        return [
            'item' => $this->items->loadDetailRelations($item),
            'previewView' => $preview['view'],
            'previewLabel' => $preview['label'],
        ];
    }
}
