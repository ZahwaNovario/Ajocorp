@props([
    'settings' => [],
])

@php
$brandName = $settings['brand_name'] ?? 'AjoClub';
// The studio kit brand mark is "AjoClub" (AJO CLUB wordmark). Older rows in
// site_settings may still say "Ajocorp"; the wordmark is the source of truth.
$brandName = $brandName === 'Ajocorp' ? 'AjoClub' : $brandName;
$contactEmail = $settings['contact_email'] ?? 'hello@ajocorp.id';
$contactNumber = trim((string) ($settings['contact_number'] ?? ''));
$contactLocation = $settings['contact_location'] ?? 'Surabaya, Indonesia';

$navLinks = [
    ['label' => 'Work', 'href' => route('projects.index'), 'active' => request()->routeIs('projects.*'), 'desc' => 'Selected projects'],
    ['label' => 'Catalog', 'href' => route('catalog.index'), 'active' => request()->routeIs('catalog.*'), 'desc' => 'Ready-made starting points'],
    ['label' => 'Services', 'href' => route('services.index'), 'active' => request()->routeIs('services.*'), 'desc' => 'What we build'],
    ['label' => 'Process', 'href' => route('process.index'), 'active' => request()->routeIs('process.*'), 'desc' => 'How a project runs'],
    ['label' => 'Studio', 'href' => route('studio.index'), 'active' => request()->routeIs('studio.*'), 'desc' => 'Who you talk to'],
    ['label' => 'Contact', 'href' => route('inquiries.create'), 'active' => request()->routeIs('inquiries.*'), 'desc' => 'Start a project'],
];
@endphp

<a
    href="#main-content"
    class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:rounded-full focus:bg-[var(--ink)] focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-[var(--ink-on-accent)]"
>
    Skip to main content
</a>

<header class="ajo-navwrap" data-ajo-masthead>
    <div class="ajo-navshell">
        <a href="{{ route('home') }}" class="ajo-nav-brand" aria-label="{{ $brandName }} home">
            <img src="{{ asset('brand/ajoclub-logo.png') }}" alt="{{ $brandName }}" class="ajo-nav-logo" width="1000" height="204" decoding="async">
        </a>

        <nav aria-label="Primary" class="ajo-nav-desk">
            <span class="ajo-nav-pill" aria-hidden="true" data-nav-pill></span>
            @foreach ($navLinks as $link)
                <a href="{{ $link['href'] }}" class="ajo-nav-item{{ $link['active'] ? ' is-active' : '' }}" data-nav-item @if ($link['active']) aria-current="page" @endif>
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="ajo-nav-actions">
            <a href="{{ route('inquiries.create') }}" class="ajo-nav-cta" data-magnetic>
                <span>Start a project</span>
                <svg viewBox="0 0 256 256" class="h-4 w-4" aria-hidden="true" fill="currentColor"><path d="M200,64V168a8,8,0,0,1-16,0V83.31L69.66,197.66a8,8,0,0,1-11.32-11.32L172.69,72H88a8,8,0,0,1,0-16H192A8,8,0,0,1,200,64Z"/></svg>
            </a>

            <button
                type="button"
                class="ajo-nav-burger"
                data-mobile-nav-toggle
                aria-expanded="false"
                aria-controls="ajo-nav-sheet"
                aria-label="Open navigation menu"
            >
                <span class="ajo-nav-burger-lines" aria-hidden="true"><i></i><i></i></span>
            </button>
        </div>
    </div>
</header>

{{-- Full-height editorial sheet (Kreativy mechanic): a side panel on tablet and desktop, a full drawer on phones. --}}
<div class="ajo-nav-scrim" data-nav-scrim hidden></div>
<aside
    id="ajo-nav-sheet"
    class="ajo-nav-sheet"
    data-mobile-nav-panel
    aria-label="Site menu"
    aria-hidden="true"
    inert
>
    <div class="ajo-nav-sheet-top">
        <span class="ajo-nav-sheet-kicker">Menu</span>
        <button type="button" class="ajo-nav-sheet-close" data-nav-close aria-label="Close navigation menu">
            <span>Close</span>
            <svg viewBox="0 0 256 256" class="h-4 w-4" aria-hidden="true" fill="currentColor"><path d="M205.66,194.34a8,8,0,0,1-11.32,11.32L128,139.31,61.66,205.66a8,8,0,0,1-11.32-11.32L116.69,128,50.34,61.66A8,8,0,0,1,61.66,50.34L128,116.69l66.34-66.35a8,8,0,0,1,11.32,11.32L139.31,128Z"/></svg>
        </button>
    </div>

    <nav class="ajo-nav-sheet-links" aria-label="Menu">
        @foreach ($navLinks as $i => $link)
            <a href="{{ $link['href'] }}" class="ajo-nav-sheet-link" style="--n:{{ $i }}" data-nav-sheet-link @if ($link['active']) aria-current="page" @endif>
                <span class="ajo-nav-sheet-index">0{{ $i + 1 }}</span>
                <span class="ajo-nav-sheet-text">
                    <b>{{ $link['label'] }}</b>
                    <small>{{ $link['desc'] }}</small>
                </span>
                <svg viewBox="0 0 256 256" class="h-5 w-5 ajo-nav-sheet-arrow" aria-hidden="true" fill="currentColor"><path d="M221.66,133.66l-72,72a8,8,0,0,1-11.32-11.32L196.69,136H40a8,8,0,0,1,0-16H196.69L138.34,61.66a8,8,0,0,1,11.32-11.32l72,72A8,8,0,0,1,221.66,133.66Z"/></svg>
            </a>
        @endforeach
    </nav>

    <div class="ajo-nav-sheet-foot">
        <div class="ajo-nav-sheet-contact">
            <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
            @if ($contactNumber !== '')
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactNumber) }}">{{ $contactNumber }}</a>
            @endif
        </div>
        <div class="ajo-nav-sheet-meta">
            <span>{{ $contactLocation }}</span>
            <a href="{{ route('inquiries.create') }}" class="ajo-nav-sheet-cta">Start a project</a>
        </div>
    </div>
</aside>
