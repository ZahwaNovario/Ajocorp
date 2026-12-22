<?php

namespace App\Http\Controllers;

use App\Application\Handlers\ListProjectsHandler;
use App\Application\Handlers\ShowProjectHandler;
use App\Application\Queries\ListProjectsQuery;
use App\Application\Queries\ShowProjectQuery;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request, ListProjectsHandler $handler): View
    {
        $serviceSlug = $request->query('service');

        return view('pages.projects.index', $handler->handle(new ListProjectsQuery(
            serviceSlug: is_string($serviceSlug) ? $serviceSlug : null,
        )));
    }

    public function show(Project $project, ShowProjectHandler $handler): View
    {
        return view('pages.projects.show', $handler->handle(new ShowProjectQuery($project)));
    }
}
