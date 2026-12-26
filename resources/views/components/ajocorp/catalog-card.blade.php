@props([
    'item',
    'headingTag' => 'h3',
])

@php
$thumbnailUrl = $item->thumbnailUrl();
$categoryName = $item->category?->name ?? 'Catalog';
$preview = $item->previewConfig();
$previewLabel = $preview['label'] ?? 'Template';
$features = is_array($item->features) ? $item->features : [];
$priceLabel = $item->formattedStartingPrice();
$plateHue = 190 + (crc32((string) $item->slug) % 40);
@endphp

<article class="group relative ajo-tilt ajo-sheen" data-spotlight="true" data-tilt>
    <a href="{{ route('catalog.show', $item) }}" class="block border-t border-[var(--rule)] pt-4 focus-visible:outline-none">
        <div class="flex items-baseline justify-between gap-3 font-mono text-[10.5px] tracking-[0.14em] text-[var(--ink-muted)] uppercase">
            <span class="truncate">{{ $categoryName }}</span>
            <span class="truncate">{{ $previewLabel }}</span>
        </div>

        <div class="relative mt-3 aspect-[16/10] w-full overflow-hidden rounded-[var(--radius-md)] border border-[var(--rule)]">
            @if ($thumbnailUrl)
                <img
                    src="{{ $thumbnailUrl }}"
                    alt="{{ $item->title }} template preview"
                    loading="lazy"
                    class="h-full w-full object-cover transition-transform duration-700 ease-[var(--ease-out-land)] group-hover:scale-[1.03]"
                >
            @else
                <div
                    class="ajo-plate h-full w-full"
                    style="--plate-h: {{ $plateHue }};"
                    aria-hidden="true"
                >
                    <div class="ajo-plate-grid"></div>
                    <div class="ajo-plate-scan"></div>
                    <div class="ajo-plate-light"></div>

                    <div class="relative flex h-full flex-col justify-between p-4">
                        <div class="flex items-start justify-between gap-3">
                            <span class="font-mono text-[10px] tracking-[0.16em] text-[var(--obsidian-soft)] uppercase">
                                {{ $item->slug }}
                            </span>
                            <span class="font-display text-3xl font-bold text-white/12">{{ strtoupper(mb_substr($item->title, 0, 2)) }}</span>
                        </div>

                        <div class="ajo-plate-bands space-y-1.5">
                            <div class="ajo-plate-band">
                                <span>Structure</span>
                                <span class="ajo-plate-dots"><i></i><i></i></span>
                            </div>
                            <div class="ajo-plate-band ml-3">
                                <span>Modules</span>
                                <span class="text-[9px] tracking-[0.12em]">ready</span>
                            </div>
                            <div class="ajo-plate-band ml-6">
                                <span>Pages</span>
                                <span class="ajo-plate-dots"><i></i><i></i><i></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="absolute top-3 right-3">
                <x-ajocorp.status-badge :status="$item->status" />
            </div>
        </div>

        <div class="mt-4 flex items-start justify-between gap-4">
            <div class="min-w-0">
                <{{ $headingTag }} class="text-[clamp(1.25rem,2vw,1.7rem)] leading-[1.08] font-bold tracking-[-0.03em] transition-colors duration-300 group-hover:text-[var(--accent)]">
                    {{ $item->title }}
                </{{ $headingTag }}>

                <p class="mt-2 max-w-[48ch] text-sm leading-relaxed text-[var(--ink-soft)]">
                    {{ $item->summary }}
                </p>
            </div>

            <span class="ajo-dual-arrow mt-1" aria-hidden="true">
                <x-ajocorp.icon name="arrow-right" class="ajo-dual-arrow-lead text-[var(--ink)]" />
                <x-ajocorp.icon name="arrow-right" class="ajo-dual-arrow-trail text-[var(--ink-on-accent)]" />
            </span>
        </div>

        @if ($features !== [] || $priceLabel !== null)
            <div class="mt-4 flex flex-wrap items-center gap-2">
                @foreach (array_slice($features, 0, 2) as $feature)
                    <span class="rounded-[var(--radius-xs)] border border-[var(--rule)] px-2 py-0.5 text-[11px] text-[var(--ink-soft)]">
                        {{ $feature }}
                    </span>
                @endforeach
                @if ($priceLabel !== null)
                    <span class="font-mono text-[11px] text-[var(--ink-muted)]">From {{ $priceLabel }}</span>
                @endif
            </div>
        @endif
    </a>
</article>
