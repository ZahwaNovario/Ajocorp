@extends('layouts.app')

@section('title', $item->title.' · Catalog · AjoClub')

@section('content')
    @php
        $thumbnailUrl = $item->thumbnailUrl();
        $preview = $item->previewConfig();
        $hasPreview = $preview !== null && view()->exists($preview['view']);
        $demoUrl = $item->safeDemoUrl();
        $features = is_array($item->features) ? $item->features : [];
        $stack = is_array($item->tech_stack) ? $item->tech_stack : [];
        $startingPrice = $item->formattedStartingPrice();
        $service = $item->service;
        $inquiryUrl = route('inquiries.create', $service !== null ? ['service' => $service->slug] : []);
        $detailHue = 190 + (crc32((string) $item->slug) % 40);
    @endphp

    <section class="py-10 sm:py-14">
        <div class="mx-auto max-w-5xl px-[var(--gutter)]">
            <a
                href="{{ route('catalog.index') }}"
                class="inline-flex items-center gap-2 rounded-full border border-[var(--rule-strong)] px-3.5 py-2 text-xs font-medium text-[var(--ink-soft)] transition hover:border-[var(--ink)] hover:text-[var(--ink)]"
            >
                <x-ajocorp.icon name="arrow-left" class="h-3.5 w-3.5" />
                <span>All catalog</span>
            </a>

            <header class="mt-7 border-b border-[var(--rule)] pb-7">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="font-mono text-[11px] tracking-[0.16em] text-[var(--ink-muted)] uppercase">
                        {{ $item->category?->name ?? 'Catalog' }}
                    </p>
                    <x-ajocorp.status-badge :status="$item->status" />
                </div>

                <h1 class="mt-3 max-w-[18ch] text-[clamp(2.2rem,5vw,4rem)] leading-[0.98] font-bold tracking-[-0.045em] text-balance">
                    {{ $item->title }}
                </h1>

                <p class="mt-4 max-w-[56ch] text-base leading-relaxed text-[var(--ink-soft)] sm:text-lg">
                    {{ $item->summary }}
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    @if ($hasPreview)
                        <x-ajocorp.island-button href="{{ route('catalog.preview', $item) }}" icon="arrow-up-right">
                            Open live preview
                        </x-ajocorp.island-button>
                    @endif

                    @if ($demoUrl)
                        <x-ajocorp.island-button href="{{ $demoUrl }}" variant="secondary" target="_blank" rel="noopener noreferrer" icon="arrow-up-right">
                            External demo
                        </x-ajocorp.island-button>
                    @endif

                    <x-ajocorp.island-button href="{{ $inquiryUrl }}" variant="{{ $hasPreview || $demoUrl ? 'secondary' : 'primary' }}" icon="arrow-up-right">
                        Start a project
                    </x-ajocorp.island-button>
                </div>
            </header>

            <div class="mt-7 overflow-hidden rounded-[var(--radius-lg)] border border-[var(--rule)]">
                @if ($thumbnailUrl)
                    <img
                        src="{{ $thumbnailUrl }}"
                        alt="{{ $item->title }} template preview"
                        class="aspect-[16/9] w-full object-cover"
                    >
                @else
                    <div class="ajo-plate aspect-[21/10] w-full" style="--plate-h: {{ $detailHue }};" aria-hidden="true">
                        <div class="ajo-plate-grid"></div>
                        <div class="relative flex h-full flex-col justify-between gap-4 p-5 sm:p-8">
                            <div class="flex items-start justify-between gap-3">
                                <span class="font-mono text-[10px] tracking-[0.16em] text-[var(--obsidian-soft)] uppercase">{{ $item->slug }}</span>
                                <span class="font-display text-5xl font-bold text-white/10">{{ strtoupper(mb_substr($item->title, 0, 2)) }}</span>
                            </div>

                            <div class="ajo-plate-bands space-y-2">
                                @foreach (['Structure', 'Modules', 'Pages'] as $plateLayer)
                                    <div class="ajo-plate-band">
                                        <span>{{ $plateLayer }}</span>
                                        <span class="ajo-plate-dots"><i></i><i></i><i></i></span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-[minmax(0,1.3fr)_minmax(0,0.7fr)]">
                <article class="rounded-[var(--radius-md)] border border-[var(--rule)] bg-[var(--paper-card)] p-6 sm:p-8">
                    <h2 class="font-mono text-[11px] tracking-[0.16em] text-[var(--accent-deep)] uppercase">About this template</h2>
                    <p class="mt-4 text-base leading-relaxed text-[var(--ink-soft)]">
                        {{ $item->description ?: $item->summary }}
                    </p>

                    @if ($features !== [])
                        <h2 class="mt-8 font-mono text-[11px] tracking-[0.16em] text-[var(--accent-deep)] uppercase">What is included</h2>
                        <ul class="mt-4 grid gap-2.5 sm:grid-cols-2">
                            @foreach ($features as $feature)
                                <li class="flex items-start gap-2.5 border-t border-[var(--rule)] pt-2.5 text-sm text-[var(--ink-soft)]">
                                    <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[var(--accent)]" aria-hidden="true"></span>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </article>

                <aside class="space-y-5">
                    @if ($startingPrice !== null)
                        <div class="rounded-[var(--radius-md)] border border-[var(--rule)] bg-[var(--paper-card)] p-5">
                            <p class="font-mono text-[10px] tracking-[0.16em] text-[var(--ink-muted)] uppercase">Starting from</p>
                            <p class="mt-2 text-2xl font-bold tracking-tight">{{ $startingPrice }}</p>
                        </div>
                    @endif

                    @if ($service !== null)
                        <div class="rounded-[var(--radius-md)] border border-[var(--rule)] bg-[var(--paper-card)] p-5">
                            <p class="font-mono text-[10px] tracking-[0.16em] text-[var(--ink-muted)] uppercase">Related service</p>
                            <p class="mt-2 text-sm font-medium">{{ $service->title }}</p>
                        </div>
                    @endif

                    @if ($stack !== [])
                        <div class="rounded-[var(--radius-md)] border border-[var(--rule)] bg-[var(--paper-card)] p-5">
                            <p class="font-mono text-[10px] tracking-[0.16em] text-[var(--ink-muted)] uppercase">Tech stack</p>
                            <div class="mt-3 flex flex-wrap gap-1.5">
                                @foreach ($stack as $tech)
                                    <span class="rounded-[var(--radius-xs)] border border-[var(--rule)] px-2 py-0.5 font-mono text-[10.5px] text-[var(--ink-soft)]">{{ $tech }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($preview !== null)
                        <div class="rounded-[var(--radius-md)] border border-[var(--rule)] bg-[var(--paper-card)] p-5">
                            <p class="font-mono text-[10px] tracking-[0.16em] text-[var(--ink-muted)] uppercase">Preview</p>
                            <p class="mt-2 text-sm font-medium">{{ $preview['label'] }}</p>
                        </div>
                    @endif
                </aside>
            </div>

            @if ($relatedItems->isNotEmpty())
                <section class="mt-14 border-t border-[var(--rule)] pt-10">
                    <x-ajocorp.section-header
                        title="More templates."
                        description="Other starting points in the same category."
                    />

                    <div class="mt-8 grid gap-x-8 gap-y-12 md:grid-cols-2" data-stagger>
                        @foreach ($relatedItems as $relatedItem)
                            <div class="min-w-0">
                                <x-ajocorp.catalog-card :item="$relatedItem" />
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </section>

    <section class="border-t border-[var(--rule)] py-12 sm:py-16">
        <div class="mx-auto max-w-[var(--container-max)] px-[var(--gutter)]">
            <x-ajocorp.next-page
                label="Next"
                title="How a project runs"
                description="Three phases, start to handover."
                href="{{ route('process.index') }}"
            />
        </div>
    </section>
@endsection
