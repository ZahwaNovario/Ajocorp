@extends('layouts.app')

@section('title', 'Catalog · AjoClub')

@section('content')
    <x-ajocorp.page-band
        eyebrow="Catalog"
        title="Ready-made starting points."
        description="Website templates and starting points you can adapt for your own project. These are separate from our client projects."
    />

    <section class="py-12 sm:py-20">
        <div class="mx-auto max-w-[var(--container-max)] px-[var(--gutter)]">
            @if ($categories->isNotEmpty())
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[var(--rule)] pb-4">
                    <nav aria-label="Filter catalog by category" class="flex flex-wrap items-center gap-2">
                        <a
                            href="{{ route('catalog.index') }}"
                            aria-current="{{ $activeCategorySlug === null ? 'page' : 'false' }}"
                            class="ajo-pill-filter"
                        >
                            All templates
                        </a>

                        @foreach ($categories as $category)
                            <a
                                href="{{ route('catalog.index', ['category' => $category->slug]) }}"
                                aria-current="{{ $activeCategorySlug === $category->slug ? 'page' : 'false' }}"
                                class="ajo-pill-filter"
                            >
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </nav>

                    <p class="font-mono text-[11px] text-[var(--ink-muted)]">
                        {{ $items->count() }} {{ \Illuminate\Support\Str::plural('template', $items->count()) }}
                    </p>
                </div>
            @endif

            @if ($items->isEmpty())
                <div class="ajo-bezel-shell mt-10">
                    <div class="ajo-bezel-core flex flex-col items-start gap-4 p-8 text-sm text-[var(--color-ink-secondary)]">
                        <p>No catalog items match this filter yet.</p>
                        @if ($activeCategorySlug !== null)
                            <x-ajocorp.island-button href="{{ route('catalog.index') }}" variant="secondary" icon="arrow-left">
                                Show all templates
                            </x-ajocorp.island-button>
                        @endif
                    </div>
                </div>
            @else
                <div class="mt-12 grid gap-x-8 gap-y-14 md:grid-cols-2" data-stagger>
                    @foreach ($items as $item)
                        <div class="min-w-0">
                            <x-ajocorp.catalog-card :item="$item" />
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="border-t border-[var(--rule)] py-12 sm:py-16">
        <div class="mx-auto max-w-[var(--container-max)] px-[var(--gutter)]">
            <x-ajocorp.next-page
                label="Next"
                title="Start a project"
                description="Tell us what you need built and how you want to adapt a template."
                href="{{ route('inquiries.create') }}"
            />
        </div>
    </section>
@endsection
