@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'headingTag' => 'h2',
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-5 md:flex-row md:items-end md:justify-between']) }}>
    <div class="min-w-0 max-w-3xl">
        @if ($eyebrow)
            <p class="font-mono text-[11px] tracking-[0.16em] text-[var(--ink-muted)] uppercase">
                {{ $eyebrow }}
            </p>
        @endif

        <{{ $headingTag }} class="mt-2 text-[clamp(1.8rem,3.4vw,3.05rem)] leading-[1.02] font-bold tracking-[-0.035em] text-balance">
            {{ $title }}
        </{{ $headingTag }}>

        @if ($description)
            <p class="mt-4 max-w-[58ch] text-base leading-relaxed text-[var(--ink-soft)]">
                {{ $description }}
            </p>
        @endif
    </div>

    @if ($slot->isNotEmpty())
        <div class="shrink-0">
            {{ $slot }}
        </div>
    @endif
</div>
