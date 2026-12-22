<?php

namespace App\Http\Controllers;

use App\Application\Handlers\GetHomePageHandler;
use App\Application\Queries\GetHomePageQuery;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(GetHomePageHandler $handler): View
    {
        return view('pages.home', $handler->handle(new GetHomePageQuery));
    }
}
