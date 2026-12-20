<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        return view('pages.projects.index', [
            'settings' => SiteSetting::query()->pluck('value', 'key')->all(),
            'projects' => Project::query()->publiclyVisible()->ordered()->get(),
        ]);
    }

    public function show(Project $project): View
    {
        abort_unless($project->isPubliclyVisible(), 404);

        return view('pages.projects.show', [
            'settings' => SiteSetting::query()->pluck('value', 'key')->all(),
            'project' => $project,
        ]);
    }
}
