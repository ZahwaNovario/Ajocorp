<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f2efe8">
    @php($brandName = ($settings['brand_name'] ?? 'AjoClub') === 'Ajocorp' ? 'AjoClub' : ($settings['brand_name'] ?? 'AjoClub'))
    <title>@yield('title', $title ?? ($brandName.' · Web studio'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{ \Illuminate\Support\Facades\Vite::fonts() }}
</head>
<body class="min-h-svh bg-[var(--paper)] text-[var(--ink)] antialiased">
    @if (request()->routeIs('home'))
        @php($tileTones = [1 => 'ink', 4 => 'accent', 9 => 'accent', 12 => 'ink', 17 => 'ink', 20 => 'accent', 22 => 'ink'])
        <div class="ajo-preloader" data-ajo-preloader aria-hidden="true">
            @for ($t = 0; $t < 24; $t++)
                <span class="ajo-preloader-tile" data-preloader-tile @if (isset($tileTones[$t])) data-tone="{{ $tileTones[$t] }}" @endif></span>
            @endfor

            <div class="ajo-preloader-core" data-preloader-core>
                <span class="font-mono text-[11px] tracking-[0.22em] text-[var(--ink-muted)] uppercase">{{ $brandName }}</span>
                <img src="{{ asset('brand/ajoclub-logo.png') }}" alt="" class="ajo-preloader-logo" width="1000" height="204">
                <span class="flex items-baseline gap-2 font-mono text-[11px] tracking-[0.18em] text-[var(--ink-muted)]">
                    Records <span class="text-[var(--accent)]">→</span> Rules <span class="text-[var(--accent)]">→</span> Screens
                    <span class="text-[var(--accent)]" data-preloader-counter>00</span>
                </span>
            </div>
        </div>
    @endif

    {{-- Page transition curtain (Apex Line mechanic, re-tuned to paper/obsidian and teal). --}}
    <div class="ajo-route-curtain" data-route-curtain aria-hidden="true"><i></i><i></i></div>
    <div class="ajo-route-progress" data-route-progress aria-hidden="true"><i></i></div>
    <div class="ajo-scroll-progress" data-scroll-progress aria-hidden="true"></div>

    <div class="ajo-grain" aria-hidden="true"></div>

    <div class="ajo-page-layer flex min-h-svh flex-col">
        @include('layouts.partials.nav', ['settings' => $settings])
        <div class="ajo-nav-spacer" aria-hidden="true"></div>

        <main id="main-content" class="flex-1" data-page-main>
            @if (session('status'))
                <div class="mx-auto max-w-[var(--container-max)] px-[var(--gutter)] pt-24">
                    <div role="status" class="flex items-center gap-3 rounded-[var(--radius-md)] border border-[oklch(0.55_0.14_150_/_0.4)] bg-[oklch(0.55_0.14_150_/_0.08)] px-4 py-3 text-sm text-[var(--ink)]">
                        <x-ajocorp.icon name="check" class="h-4 w-4 shrink-0 text-[var(--color-success)]" />
                        <span>{{ session('status') }}</span>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        <x-ajocorp.curtain-footer :settings="$settings" />
    </div>
</body>
</html>
