<?php

declare(strict_types=1);

namespace App\Support;

use App\Domain\Enums\InquiryStatus;
use App\Domain\Enums\ProjectStatus;
use App\Models\Inquiry;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\TeamMember;

/**
 * Data for the admin dashboard page. Kept out of the Blade view so the page
 * only formats; every section falls back to a real empty state.
 */
final class DashboardData
{
    /** @return array<string, mixed> */
    public static function build(string $adminName): array
    {
        $inquiries = Inquiry::query()->latest()->take(500)->get();
        $services = Service::query()->orderBy('sort_order')->get();
        $projects = Project::query()->orderBy('sort_order')->get();
        $open = $inquiries->where('status', InquiryStatus::New->value)->count();
        $activeServices = $services->where('is_active', true)->count();

        $months = BudgetParser::monthlySeries($inquiries);
        $max = max(1, max(array_map(static fn (array $m): int => $m['open'] + $m['won'], $months)));

        $feed = collect()
            ->merge(self::recent(Inquiry::query()->latest('updated_at')->take(8)->get(), 'INQ', static fn (Inquiry $r): array => [
                'INQ-'.str_pad((string) $r->getKey(), 4, '0', STR_PAD_LEFT),
                'New inquiry from '.$r->name,
                BudgetParser::label($r->budget_range),
                InquiryStatus::tryFrom((string) $r->status)?->label() ?? ucfirst((string) $r->status),
                $r->updated_at,
                route('filament.admin.resources.inquiries.index'),
            ]))
            ->merge(self::recent(Project::query()->latest('updated_at')->take(8)->get(), 'PRJ', static fn (Project $r): array => [
                'PRJ-'.str_pad((string) $r->getKey(), 4, '0', STR_PAD_LEFT),
                $r->title,
                '',
                ProjectStatus::tryFrom((string) $r->status)?->label() ?? ucfirst(str_replace('_', ' ', (string) $r->status)),
                $r->updated_at,
                route('filament.admin.resources.projects.index'),
            ]))
            ->merge(self::recent(Service::query()->latest('updated_at')->take(8)->get(), 'SRV', static fn (Service $r): array => [
                'SRV-'.str_pad((string) $r->getKey(), 4, '0', STR_PAD_LEFT),
                $r->title,
                '',
                $r->is_active ? 'Active' : 'Inactive',
                $r->updated_at,
                route('filament.admin.resources.services.index'),
            ]))
            ->merge(self::recent(SiteSetting::query()->latest('updated_at')->take(8)->get(), 'SET', static fn (SiteSetting $r): array => [
                'SET-'.str_pad((string) $r->getKey(), 4, '0', STR_PAD_LEFT),
                $r->key,
                '',
                'Saved',
                $r->updated_at,
                route('filament.admin.resources.site-settings.index'),
            ]))
            ->merge(self::recent(TeamMember::query()->latest('updated_at')->take(8)->get(), 'TEAM', static fn (TeamMember $r): array => [
                'TEAM-'.str_pad((string) $r->getKey(), 4, '0', STR_PAD_LEFT),
                $r->name,
                '',
                'Active',
                $r->updated_at,
                route('filament.admin.resources.team-members.index'),
            ]))
            ->sortByDesc('at')
            ->take(7)
            ->values();

        $hour = (int) now()->format('G');

        return [
            'greeting' => $hour < 11 ? 'Good morning' : ($hour < 15 ? 'Good afternoon' : ($hour < 18 ? 'Good evening' : 'Good night')),
            'name' => explode(' ', trim($adminName))[0] ?: 'Admin',
            'pipeline' => (int) round($inquiries->sum(static fn (Inquiry $i): float => BudgetParser::midpointRupiah($i->budget_range))),
            'open' => $open,
            'tiles' => [
                ['Total inquiries', $inquiries->count(), $open.' new', 'inquiries'],
                ['Total projects', $projects->count(), $projects->where('status', ProjectStatus::Completed->value)->count().' completed', 'projects'],
                ['Active services', $activeServices, $services->count().' total', 'services'],
                ['Site settings', SiteSetting::query()->count(), '', 'site-settings'],
            ],
            'months' => array_map(static fn (array $m): array => $m + [
                'ho' => $m['open'] > 0 ? max(8, (int) round($m['open'] / $max * 100)) : 0,
                'hw' => $m['won'] > 0 ? max(8, (int) round($m['won'] / $max * 100)) : 0,
            ], $months),
            'services' => $services,
            'activeServices' => $activeServices,
            'featured' => $projects->where('is_featured', true)->take(2)->values(),
            'feed' => $feed,
        ];
    }

    /**
     * @param  iterable<object>  $records
     * @param  callable(object): array{0:string,1:string,2:string,3:string,4:mixed,5:string}  $map
     * @return list<array{id:string,title:string,value:string,status:string,at:mixed,url:string}>
     */
    private static function recent(iterable $records, string $tag, callable $map): array
    {
        $out = [];
        foreach ($records as $record) {
            [$id, $title, $value, $status, $at, $url] = $map($record);
            $out[] = compact('id', 'title', 'value', 'status', 'at', 'url');
        }

        return $out;
    }
}
