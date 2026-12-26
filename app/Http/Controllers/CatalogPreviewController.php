<?php

namespace App\Http\Controllers;

use App\Application\Handlers\ShowCatalogPreviewHandler;
use App\Models\CatalogItem;
use Illuminate\Http\Response;

class CatalogPreviewController extends Controller
{
    public function __invoke(CatalogItem $catalogItem, ShowCatalogPreviewHandler $handler): Response
    {
        $data = $handler->handle($catalogItem);
        $item = $data['item'];
        $inquiryParameters = $item->service !== null ? ['service' => $item->service->slug] : [];

        return response()
            ->view($data['previewView'], [
                'catalogItem' => $item,
                'item' => $item,
                'previewLabel' => $data['previewLabel'],
                'catalogUrl' => route('catalog.show', $item),
                'inquiryUrl' => route('inquiries.create', $inquiryParameters),
            ])
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
