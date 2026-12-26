<?php

namespace App\Http\Controllers;

use App\Application\Handlers\ListCatalogHandler;
use App\Application\Handlers\ShowCatalogHandler;
use App\Application\Queries\ListCatalogQuery;
use App\Application\Queries\ShowCatalogQuery;
use App\Models\CatalogItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request, ListCatalogHandler $handler): View
    {
        $categorySlug = $request->query('category');

        return view('pages.catalog.index', $handler->handle(new ListCatalogQuery(
            categorySlug: is_string($categorySlug) ? $categorySlug : null,
        )));
    }

    public function show(CatalogItem $catalogItem, ShowCatalogHandler $handler): View
    {
        return view('pages.catalog.show', $handler->handle(new ShowCatalogQuery($catalogItem)));
    }
}
