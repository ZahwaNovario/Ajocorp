<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#f2efe8">
    <title>{{ $catalogItem->title }} preview · {{ $previewLabel }} · AjoClub</title>
    @vite(['resources/css/app.css', 'resources/css/catalog-preview.css'])
    {{ \Illuminate\Support\Facades\Vite::fonts() }}
    @stack('preview-styles')
</head>
<body class="min-h-svh bg-[var(--paper)] text-[var(--ink)] antialiased">
    <a
        href="{{ $catalogUrl }}"
        class="fixed bottom-4 left-4 z-50 inline-flex items-center gap-2 rounded-full border border-[var(--rule-strong)] bg-[var(--paper-card)] px-4 py-2.5 text-xs font-semibold text-[var(--ink)] shadow-[var(--shadow-directional-md)] transition hover:border-[var(--ink)]"
        aria-label="Back to catalog details"
    >
        <x-ajocorp.icon name="arrow-left" class="h-4 w-4" />
        <span>Back</span>
    </a>

    <main class="min-h-svh">
        @yield('content')
    </main>

    @vite(['resources/js/catalog-preview.js'])
    @stack('preview-scripts')
</body>
</html>
