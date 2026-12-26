<?php

namespace App\Providers;

use App\Application\Contracts\CatalogCategoryRepository;
use App\Application\Contracts\CatalogItemRepository;
use App\Application\Contracts\InquiryRepository;
use App\Application\Contracts\ProjectRepository;
use App\Application\Contracts\ServiceRepository;
use App\Application\Contracts\TeamMemberRepository;
use App\Domain\Contracts\SiteSettingReader;
use App\Domain\Contracts\TurnstileGateway;
use App\Infrastructure\Persistence\CachingCatalogCategoryRepository;
use App\Infrastructure\Persistence\CachingServiceRepository;
use App\Infrastructure\Persistence\CachingSiteSettingRepository;
use App\Infrastructure\Persistence\CachingTeamMemberRepository;
use App\Infrastructure\Persistence\EloquentCatalogItemRepository;
use App\Infrastructure\Persistence\EloquentInquiryRepository;
use App\Infrastructure\Persistence\EloquentProjectRepository;
use App\Models\Inquiry;
use App\Observers\InquiryObserver;
use App\Services\TurnstileVerifier;
use Illuminate\Auth\Events\Failed;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        SiteSettingReader::class => CachingSiteSettingRepository::class,
        ServiceRepository::class => CachingServiceRepository::class,
        ProjectRepository::class => EloquentProjectRepository::class,
        CatalogCategoryRepository::class => CachingCatalogCategoryRepository::class,
        CatalogItemRepository::class => EloquentCatalogItemRepository::class,
        TeamMemberRepository::class => CachingTeamMemberRepository::class,
        InquiryRepository::class => EloquentInquiryRepository::class,
        TurnstileGateway::class => TurnstileVerifier::class,
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Inquiry::observe(InquiryObserver::class);

        RateLimiter::for('inquiries', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        $trustedProxies = config('app.trusted_proxies');

        if (filled($trustedProxies)) {
            TrustProxies::at(
                $trustedProxies === '*'
                    ? '*'
                    : array_values(array_filter(array_map('trim', explode(',', (string) $trustedProxies)))),
            );
        }

        if (app()->isProduction()) {
            config([
                'app.debug' => false,
                'session.secure' => true,
            ]);

            URL::forceScheme('https');
        }

        Event::listen(Failed::class, function (Failed $event): void {
            Log::warning('Failed login attempt.', [
                'email' => $event->credentials['email'] ?? null,
                'ip' => request()->ip(),
            ]);
        });
    }
}
