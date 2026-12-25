<?php

namespace App\Filament\Pages;

use App\Domain\Enums\ProjectStatus;
use App\Support\BudgetParser;
use App\Support\DashboardData;
use BackedEnum;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends BaseDashboard
{
    protected string $view = 'filament.pages.dashboard';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;
    protected static ?string $navigationLabel = 'Overview';

    public function getHeading(): string|Htmlable { return ''; }
    public function getTitle(): string|Htmlable { return 'Overview'; }

    protected function getViewData(): array
    {
        $data = DashboardData::build((string) auth()->user()?->name);

        // The kit view describes the featured flip-cards as projects with a label.
        $data['featured'] = $data['featured']->map(function ($p) {
            $p->setAttribute('status_label', ProjectStatus::tryFrom((string) $p->status)?->label() ?? (string) $p->status);

            return $p;
        });

        return $data + [
            'urls' => [
                'inquiries' => $this->url('inquiries'),
                'projects' => $this->url('projects'),
                'services' => $this->url('services'),
                'site-settings' => $this->url('site-settings'),
                'team-members' => $this->url('team-members'),
            ],
        ];
    }

    private function url(string $slug): string
    {
        return rtrim(filament()->getUrl() ?? url('/admin'), '/').'/'.$slug;
    }
}
