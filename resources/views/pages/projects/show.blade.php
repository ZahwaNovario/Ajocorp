@extends('layouts.app')

@section('content')
    @php
        $liveUrl = $project->safeLiveUrl();
        $repoUrl = $project->safeRepoUrl();
        $thumbnailUrl = $project->thumbnailUrl();
        $stack = is_array($project->tech_stack) ? $project->tech_stack : [];
        $detailHue = 190 + (crc32((string) $project->slug) % 40);
    @endphp

    <section class="py-10 sm:py-14">
        <div class="mx-auto max-w-5xl px-[var(--gutter)]">
            <a
                href="{{ route('projects.index') }}"
                class="inline-flex items-center gap-2 rounded-full border border-[var(--rule-strong)] px-3.5 py-2 text-xs font-medium text-[var(--ink-soft)] transition hover:border-[var(--ink)] hover:text-[var(--ink)]"
            >
                <x-ajocorp.icon name="arrow-left" class="h-3.5 w-3.5" />
                <span>All work</span>
            </a>

            <header class="mt-7 border-b border-[var(--rule)] pb-7">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="font-mono text-[11px] tracking-[0.16em] text-[var(--ink-muted)] uppercase">
                        {{ $project->client_name ?: 'Studio build' }}
                    </p>
                    <x-ajocorp.status-badge :status="$project->status" />
                </div>

                <h1 class="mt-3 max-w-[18ch] text-[clamp(2.2rem,5vw,4rem)] leading-[0.98] font-bold tracking-[-0.045em] text-balance">
                    {{ $project->title }}
                </h1>

                <p class="mt-4 max-w-[56ch] text-base leading-relaxed text-[var(--ink-soft)] sm:text-lg">
                    {{ $project->summary }}
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    @if ($project->relationLoaded('services') && $project->services->isNotEmpty())
                        @foreach ($project->services as $service)
                            <a
                                href="{{ route('inquiries.create', ['service' => $service->slug]) }}"
                                class="rounded-full border border-[var(--rule)] px-3 py-1 text-xs font-medium text-[var(--ink-soft)] transition hover:border-[var(--accent)] hover:text-[var(--accent)]"
                            >
                                {{ $service->title }}
                            </a>
                        @endforeach
                    @endif

                    @if ($liveUrl)
                        <x-ajocorp.island-button href="{{ $liveUrl }}" target="_blank" rel="noopener noreferrer" icon="arrow-up-right">
                            Visit live site
                        </x-ajocorp.island-button>
                    @endif
                    @if ($repoUrl)
                        <x-ajocorp.island-button href="{{ $repoUrl }}" variant="secondary" target="_blank" rel="noopener noreferrer" icon="github-logo">
                            Repository
                        </x-ajocorp.island-button>
                    @endif
                </div>
            </header>

            <div class="mt-7 overflow-hidden rounded-[var(--radius-lg)] border border-[var(--rule)]">
                @if ($thumbnailUrl)
                    <img
                        src="{{ $thumbnailUrl }}"
                        alt="{{ $project->title }} interface preview"
                        class="aspect-[16/9] w-full object-cover"
                    >
                @else
                    <div class="ajo-plate aspect-[21/10] w-full" style="--plate-h: {{ $detailHue }};" aria-hidden="true">
                        <div class="ajo-plate-grid"></div>
                        <div class="relative flex h-full flex-col justify-between gap-4 p-5 sm:p-8">
                            <div class="flex items-start justify-between gap-3">
                                <span class="font-mono text-[10px] tracking-[0.16em] text-[var(--obsidian-soft)] uppercase">{{ $project->slug }}</span>
                                <span class="font-display text-5xl font-bold text-white/10">{{ strtoupper(mb_substr($project->title, 0, 2)) }}</span>
                            </div>

                            <div class="grid items-end gap-5 sm:grid-cols-[minmax(0,1fr)_minmax(0,1fr)]">
                                <div class="ajo-plate-bands space-y-2">
                                    @foreach (['Intake', 'Process', 'Report'] as $plateLayer)
                                        <div class="ajo-plate-band">
                                            <span>{{ $plateLayer }}</span>
                                            <span class="ajo-plate-dots"><i></i><i></i><i></i></span>
                                        </div>
                                    @endforeach
                                </div>

                                    <div class="space-y-1.5 font-mono text-[10px] text-[var(--obsidian-soft)]">
                                        @foreach ($stack ? array_slice($stack, 0, 4) : ['Web application', 'Admin panel', 'Responsive UI'] as $plateTech)
                                            <p class="flex items-center justify-between gap-3 border-b border-white/10 pb-1.5">
                                                <span class="uppercase tracking-[0.12em]">{{ $plateTech }}</span>
                                                <span class="text-[var(--accent-on-dark)]">in use</span>
                                            </p>
                                        @endforeach
                                    </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-2" data-stagger>
                <article class="border-t-2 border-[var(--ink)] pt-4">
                    <p class="font-mono text-[10.5px] tracking-[0.16em] text-[var(--ink-muted)] uppercase">The problem</p>
                    <p class="mt-3 text-base leading-relaxed text-[var(--ink)]">
                        {{ $project->challenge ?: 'Case notes for this project are being written.' }}
                    </p>
                </article>

                <article class="border-t-2 border-[var(--accent)] pt-4">
                    <p class="font-mono text-[10.5px] tracking-[0.16em] text-[var(--accent)] uppercase">What we built</p>
                    <p class="mt-3 text-base leading-relaxed text-[var(--ink)]">
                        {{ $project->solution ?: 'Case notes for this project are being written.' }}
                    </p>
                </article>
            </div>

            @if ($stack !== [])
                <div class="mt-8 flex flex-wrap items-center gap-2 border-t border-[var(--rule)] pt-5" data-reveal>
                    <span class="mr-2 font-mono text-[10.5px] tracking-[0.16em] text-[var(--ink-muted)] uppercase">Stack</span>
                    @foreach ($stack as $tech)
                        <span class="rounded-[var(--radius-xs)] border border-[var(--rule)] px-2.5 py-1 font-mono text-[11px] text-[var(--ink-soft)]">{{ $tech }}</span>
                    @endforeach
                </div>
            @endif

            @if ($project->relationLoaded('teamMembers') && $project->teamMembers->isNotEmpty())
                <div class="mt-10" data-reveal>
                    <p class="font-mono text-[10.5px] tracking-[0.16em] text-[var(--ink-muted)] uppercase">People on this project</p>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        @foreach ($project->teamMembers as $member)
                            @php
                                $avatarUrl = $member->avatarUrl();
                                $pivotRole = $member->pivot?->role_on_project;
                            @endphp
                            <div class="flex items-center gap-4 border-t border-[var(--rule)] pt-4">
                                @if ($avatarUrl)
                                    <img src="{{ $avatarUrl }}" alt="{{ $member->name }}" loading="lazy" class="h-11 w-11 shrink-0 rounded-[10px] object-cover">
                                @else
                                    <span class="ajo-monogram !h-11 !w-11 !text-[11px]" aria-hidden="true">
                                        <span>{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($member->name, 0, 2)) }}</span>
                                    </span>
                                @endif
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-[var(--ink)]">{{ $member->name }}</p>
                                    <p class="truncate font-mono text-[11px] text-[var(--ink-muted)]">
                                        {{ $pivotRole ?: $member->role }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <section class="border-t border-[var(--rule)] py-12 sm:py-16">
        <div class="mx-auto max-w-[var(--container-max)] px-[var(--gutter)]">
            <x-ajocorp.next-page
                label="Next"
                title="Have a project like this?"
                description="Send a short brief. You get a written reply within one business day."
                href="{{ route('inquiries.create') }}"
            />
        </div>
    </section>
@endsection
