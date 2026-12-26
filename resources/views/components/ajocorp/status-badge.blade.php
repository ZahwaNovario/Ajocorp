@props([
    'status' => 'completed',
])

@php
$dot = match ($status) {
    'completed', 'published' => 'bg-[oklch(0.72_0.17_150)]',
    'in_progress' => 'bg-[oklch(0.72_0.16_75)]',
    'coming_soon' => 'bg-[oklch(0.78_0.15_95)]',
    default => 'bg-white/50',
};

$label = \App\Domain\Enums\CatalogStatus::tryFrom((string) $status)?->label()
    ?? \App\Domain\Enums\ProjectStatus::tryFrom((string) $status)?->label()
    ?? str_replace('_', ' ', ucfirst((string) $status));
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full bg-[var(--ink)] px-2.5 py-1 font-mono text-[10px] font-medium tracking-[0.08em] text-[var(--ink-on-accent)] uppercase shadow-[0_6px_16px_-8px_rgba(0,0,0,0.6)]']) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $dot }}" aria-hidden="true"></span>
    <span>{{ $label }}</span>
</span>
