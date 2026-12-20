<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $settings = SiteSetting::query()->pluck('value', 'key')->all();

        return view('pages.home', [
            'settings' => $settings,
            'services' => Service::query()->active()->get(),
            'featuredProjects' => Project::query()->publiclyVisible()->featured()->ordered()->get(),
            'teamMembers' => TeamMember::query()->ordered()->get(),
        ]);
    }
}
