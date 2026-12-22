@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'index' => null,
])

{{-- Dark editorial band (Apex Line "band" mechanic, paper palette): every subpage opens on obsidian. --}}
<section {{ $attributes->merge(['class' => 'ajo-page-band']) }}>
    <div class="ajo-page-band-grid" aria-hidden="true"></div>
    <div class="mx-auto max-w-[var(--container-max)] px-[var(--gutter)] pt-14 pb-10 sm:pt-20 sm:pb-14">
        @if ($eyebrow)
            <p class="font-mono text-[11px] tracking-[0.2em] text-[var(--gold-soft)] uppercase">{{ $eyebrow }}</p>
        @endif

        <div class="mt-5 grid gap-6 lg:grid-cols-[minmax(0,1.3fr)_minmax(0,0.7fr)] lg:items-end lg:gap-12">
            <div class="min-w-0">
                <h1 class="max-w-[18ch] text-[clamp(2.3rem,5.6vw,4.8rem)] leading-[0.98] font-bold tracking-[-0.045em] text-balance">
                    {{ $title }}
                </h1>
                @if ($description)
                    <p class="mt-5 max-w-[56ch] text-base leading-relaxed text-[var(--obsidian-soft)] sm:text-lg">
                        {{ $description }}
                    </p>
                @endif
            </div>

            <div class="min-w-0 lg:justify-self-end">
                @if ($slot->isNotEmpty())
                    {{ $slot }}
                @elseif ($index)
                    <p class="font-mono text-[11px] tracking-[0.2em] text-[var(--obsidian-muted)] uppercase">{{ $index }}</p>
                @endif
            </div>
        </div>
    </div>
</section>
