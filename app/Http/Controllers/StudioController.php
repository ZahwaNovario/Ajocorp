<?php

namespace App\Http\Controllers;

use App\Application\Handlers\GetStudioPagesHandler;
use Illuminate\View\View;

class StudioController extends Controller
{
    public function services(GetStudioPagesHandler $handler): View
    {
        return view('pages.services', $handler->handle());
    }

    public function process(GetStudioPagesHandler $handler): View
    {
        return view('pages.process', $handler->handle());
    }

    public function studio(GetStudioPagesHandler $handler): View
    {
        return view('pages.studio', $handler->handle());
    }
}
