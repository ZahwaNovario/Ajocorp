@extends('layouts.app')

@section('title', 'Selected work · AjoClub')

@section('content')
    <section class="py-14 sm:py-20">
        <div class="mx-auto max-w-[var(--container-max)] px-[var(--gutter)]">
            <x-ajocorp.section-header
                heading-tag="h1"
                title="Selected work."
                description="Systems for operations, membership, and archives."
            >
                <x-ajocorp.island-button href="{{ route('inquiries.create') }}" magnetic icon="arrow-up-right">
                    Start a project
                </x-ajocorp.island-button>
            </x-ajocorp.section-header>

            @if ($services->isNotEmpty())
                <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-y border-[var(--rule)] py-4">
                    <nav aria-label="Filter projects by service" class="flex flex-wrap items-center gap-2">
                        <a
                            href="{{ route('projects.index') }}"
                            aria-current="{{ $activeServiceSlug === null ? 'page' : 'false' }}"
                            class="ajo-pill-filter"
                        >
                            All projects
                        </a>

                        @foreach ($services as $service)
                            <a
                                href="{{ route('projects.index', ['service' => $service->slug]) }}"
                                aria-current="{{ $activeServiceSlug === $service->slug ? 'page' : 'false' }}"
                                class="ajo-pill-filter"
                            >
                                {{ $service->title }}
                            </a>
                        @endforeach
                    </nav>

                    <p class="font-mono text-[11px] text-[var(--ink-muted)]">
                        {{ $projects->count() }} {{ \Illuminate\Support\Str::plural('project', $projects->count()) }}
                    </p>
                </div>
            @endif

            @if ($projects->isEmpty())
                <div class="ajo-bezel-shell mt-10">
                    <div class="ajo-bezel-core flex flex-col items-start gap-4 p-8 text-sm text-[var(--color-ink-secondary)]">
                        <p>No public projects match this filter yet.</p>
                        @if ($activeServiceSlug !== null)
                            <x-ajocorp.island-button href="{{ route('projects.index') }}" variant="secondary" icon="arrow-left">
                                Show all projects
                            </x-ajocorp.island-button>
                        @endif
                    </div>
                </div>
            @else
                <div class="mt-12 grid gap-x-8 gap-y-14 md:grid-cols-2" data-stagger>
                    @foreach ($projects as $project)
                        <div class="min-w-0">
                            <x-ajocorp.project-card :project="$project" heading-tag="h2" />
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection

