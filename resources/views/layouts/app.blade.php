<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? ($settings['brand_name'] ?? 'Ajocorp') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#070c16] text-slate-100 antialiased selection:bg-[#00b4f0]/25 selection:text-white">
    @php($brandName = $settings['brand_name'] ?? 'Ajocorp')
    @php($contactEmail = $settings['contact_email'] ?? 'hello@ajocorp.id')
    @php($contactLocation = $settings['contact_location'] ?? 'Surabaya, Indonesia')

    <header class="border-b border-white/10 bg-[#070c16]/95">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-6 py-4">
            <a href="{{ route('home') }}" class="group inline-flex items-center gap-3 focus:outline-2 focus:outline-offset-4 focus:outline-[#00b4f0]">
                <span class="flex h-9 w-9 items-center justify-center rounded-md border border-white/15 bg-white/[0.03] font-mono text-xs font-semibold tracking-tight text-slate-100">
                    &lt;/&gt;
                </span>
                <span class="bg-gradient-to-r from-[#00b4f0] via-[#63d471] to-[#d4e134] bg-clip-text text-lg font-semibold tracking-tight text-transparent">
                    {{ $brandName }}
                </span>
            </a>

            <nav aria-label="Primary" class="flex items-center gap-6 text-sm text-slate-300">
                <a href="{{ route('home') }}#services" class="transition hover:text-white focus:outline-2 focus:outline-offset-4 focus:outline-[#00b4f0]">Services</a>
                <a href="{{ route('projects.index') }}" class="transition hover:text-white focus:outline-2 focus:outline-offset-4 focus:outline-[#00b4f0]">Projects</a>
                <a href="{{ route('home') }}#about" class="transition hover:text-white focus:outline-2 focus:outline-offset-4 focus:outline-[#00b4f0]">Team</a>
                <a href="{{ route('inquiries.create') }}" class="rounded-md border border-white/15 bg-white/[0.04] px-3.5 py-1.5 font-medium text-white transition hover:border-[#00b4f0]/60 hover:bg-[#00b4f0]/10 focus:outline-2 focus:outline-offset-4 focus:outline-[#00b4f0]">
                    Start Inquiry
                </a>
            </nav>
        </div>
    </header>

    <main>
        @if (session('status'))
            <div class="mx-auto max-w-6xl px-6 pt-6">
                <div role="status" class="rounded-lg border border-[#63d471]/40 bg-[#63d471]/10 px-4 py-3 text-sm text-emerald-200">
                    {{ session('status') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mt-20 border-t border-white/10 bg-[#050911]">
        <div class="mx-auto flex max-w-6xl flex-col justify-between gap-6 px-6 py-10 text-sm text-slate-400 sm:flex-row sm:items-center">
            <div>
                <p class="font-medium text-slate-200">{{ $brandName }}</p>
                <p class="mt-1">{{ $contactLocation }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-6">
                <a href="mailto:{{ $contactEmail }}" class="transition hover:text-slate-200 focus:outline-2 focus:outline-offset-4 focus:outline-[#00b4f0]">{{ $contactEmail }}</a>
                <a href="{{ route('projects.index') }}" class="transition hover:text-slate-200 focus:outline-2 focus:outline-offset-4 focus:outline-[#00b4f0]">Projects</a>
                <a href="{{ route('inquiries.create') }}" class="transition hover:text-slate-200 focus:outline-2 focus:outline-offset-4 focus:outline-[#00b4f0]">Inquiries</a>
            </div>
        </div>
    </footer>
</body>
</html>
