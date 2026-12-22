@extends('layouts.app')

@section('content')
    @php
        $settings = $settings ?? [];
        $eyebrow = $settings['hero_eyebrow'] ?? 'Web studio · Surabaya';
        $headline = $settings['hero_headline'] ?? 'Your workflow, built into a system you own.';
        $subheadline = $settings['hero_subheadline'] ?? 'We design and build internal tools, company sites, and member platforms. You work with the people building it.';
        $contactLocation = $settings['contact_location'] ?? 'Surabaya, Indonesia';

        $steps = [
            [
                'index' => '01',
                'title' => $settings['workflow_step_1_title'] ?? 'Scope & plan',
                'desc' => $settings['workflow_step_1_desc'] ?? 'We map how your team works today, decide what the system must do, and agree the phases in writing.',
                'artifacts' => ['Workflow map', 'Fixed scope and timeline', 'Cost agreed upfront'],
            ],
            [
                'index' => '02',
                'title' => $settings['workflow_step_2_title'] ?? 'Build & review',
                'desc' => $settings['workflow_step_2_desc'] ?? 'We build in short rounds and show working screens every week or two, so changes stay cheap.',
                'artifacts' => ['Working screens each round', 'Weekly or biweekly demo', 'Changes agreed in writing'],
            ],
            [
                'index' => '03',
                'title' => $settings['workflow_step_3_title'] ?? 'Test & handover',
                'desc' => $settings['workflow_step_3_desc'] ?? 'We test with your team, write the runbook, and hand over the system with full access.',
                'artifacts' => ['Team walkthrough', 'Written runbook', 'Code, data, and access'],
            ],
        ];

        $flowPlates = [
            'custom-web-applications' => [
                'caption' => 'One flow from request to report. The same records, no re-typing.',
                'nodes' => ['Request', 'Approval', 'Ledger', 'Reports'],
            ],
            'company-community-platforms' => [
                'caption' => 'Public pages and member data share one structure. Your team edits content without breaking the layout.',
                'nodes' => ['Pages', 'Directory', 'Search', 'Inquiry'],
            ],
            'refactoring-security-hardening' => [
                'caption' => 'Fix the riskiest parts first, then rebuild in steps while the old system keeps running.',
                'nodes' => ['Audit', 'Rebuild', 'Migrate', 'Handover'],
            ],
        ];
        $defaultFlow = [
            'caption' => 'One flow from first contact to final report.',
            'nodes' => ['Intake', 'Review', 'Record', 'Report'],
        ];
    @endphp

    {{-- Hero: headline with the working-system panel --}}
    <section class="relative overflow-x-clip">
        <div class="pointer-events-none absolute inset-0 ajo-grid-backdrop" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-[var(--container-max)] px-[var(--gutter)] pt-4 pb-10 lg:pt-8 lg:pb-14">
            <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-10">
                <div class="min-w-0 lg:col-span-7">
                    <p class="ajo-hero-fade font-mono text-[11px] tracking-[0.18em] text-[var(--ink-muted)] uppercase">
                        {{ $eyebrow }}
                    </p>

                    <h1
                        data-hero-title
                        class="mt-5 max-w-[14ch] text-[clamp(2.4rem,5.2vw,4.9rem)] leading-[0.98] font-bold tracking-[-0.045em] text-balance"
                    >
                        {{ $headline }}
                    </h1>

                    <p class="ajo-hero-fade mt-6 max-w-[42ch] text-base leading-relaxed text-[var(--ink-soft)] sm:text-lg" style="--d: 340ms">
                        {{ $subheadline }}
                    </p>

                    <div class="ajo-hero-fade mt-8 flex flex-wrap items-center gap-3" style="--d: 440ms">
                        <x-ajocorp.island-button href="{{ route('inquiries.create') }}" magnetic icon="arrow-up-right">
                            Start a project
                        </x-ajocorp.island-button>

                        <x-ajocorp.island-button href="{{ route('projects.index') }}" variant="secondary" dual-arrow>
                            See our work
                        </x-ajocorp.island-button>
                    </div>
                </div>

                <div class="min-w-0 lg:col-span-5" data-reveal>
                    <x-ajocorp.system-map :location="$contactLocation" />
                </div>
            </div>
        </div>

        @if ($services->isNotEmpty())
            <nav aria-label="Services" class="border-y border-[var(--rule)]">
                <div class="mx-auto max-w-[var(--container-max)] px-[var(--gutter)]">
                    <div class="grid sm:grid-cols-3" data-stagger>
                        @foreach ($services as $index => $service)
                            <a
                                href="{{ route('services.index') }}#{{ $service->slug }}"
                                class="group flex items-center gap-4 border-[var(--rule)] py-5 transition-colors sm:border-l sm:px-6 {{ $loop->first ? 'sm:border-l-0 sm:pl-0' : '' }} {{ $loop->last ? 'border-t sm:border-t-0 sm:pr-0' : '' }}"
                            >
                                <span class="font-mono text-[10.5px] tracking-[0.16em] text-[var(--ink-muted)]">0{{ $index + 1 }}</span>
                                <span class="min-w-0 flex-1 font-display text-lg font-bold tracking-[-0.03em] transition-colors group-hover:text-[var(--accent)]">
                                    {{ $service->title }}
                                </span>
                                <span class="ajo-dual-arrow !h-8 !w-8" aria-hidden="true">
                                    <x-ajocorp.icon name="arrow-right" class="ajo-dual-arrow-lead !h-3.5 !w-3.5" />
                                    <x-ajocorp.icon name="arrow-right" class="ajo-dual-arrow-trail !h-3.5 !w-3.5 text-[var(--ink-on-accent)]" />
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </nav>
        @endif
    </section>

    {{-- Services: editorial rows with a working flow plate --}}
    <section id="capabilities" class="scroll-mt-24 py-[var(--space-section)]">
        <div class="mx-auto max-w-[var(--container-max)] px-[var(--gutter)]">
            <x-ajocorp.section-header
                title="What we build."
                description="Three services. One way of working."
            />

            @if ($services->isEmpty())
                <p class="mt-10 max-w-[50ch] text-[var(--ink-soft)]">
                    Service notes are being updated. Send a short brief and we will reply either way.
                </p>
            @else
                <div class="mt-10" data-cap-deck>
                    <div class="flex items-center justify-between gap-4 pb-3">
                        <span class="font-mono text-[11px] tracking-[0.14em] text-[var(--ink-muted)] uppercase">Services</span>
                        <div class="flex items-center gap-2.5">
                            <span class="font-mono text-[11px] text-[var(--ink-muted)]" data-pillar-counter>01 / {{ str_pad((string) $services->count(), 2, '0', STR_PAD_LEFT) }}</span>
                            <button type="button" data-pillar-prev aria-label="Previous service" class="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-[var(--rule-strong)] transition hover:border-[var(--ink)] hover:bg-[var(--ink)] hover:text-[var(--ink-on-accent)]">
                                <x-ajocorp.icon name="caret-left" class="h-4 w-4" />
                            </button>
                            <button type="button" data-pillar-next aria-label="Next service" class="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-[var(--rule-strong)] transition hover:border-[var(--ink)] hover:bg-[var(--ink)] hover:text-[var(--ink-on-accent)]">
                                <x-ajocorp.icon name="caret-right" class="h-4 w-4" />
                            </button>
                        </div>
                    </div>

                    <div>
                        @foreach ($services as $index => $service)
                            @php
                                $plate = $flowPlates[$service->slug] ?? $defaultFlow;
                            @endphp
                            <div class="ajo-cap-row" data-cap-row data-open="{{ $index === 0 ? 'true' : 'false' }}">
                                <button
                                    type="button"
                                    id="cap-tab-{{ $service->slug }}"
                                    class="ajo-cap-trigger"
                                    data-pillar-tab
                                    aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                    aria-controls="cap-panel-{{ $service->slug }}"
                                >
                                    <span class="ajo-cap-index">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="ajo-cap-title">{{ $service->title }}</span>
                                    <span class="ajo-cap-plus" aria-hidden="true"></span>
                                </button>

                                <div
                                    id="cap-panel-{{ $service->slug }}"
                                    class="ajo-cap-panel"
                                    data-pillar-panel
                                    role="region"
                                    aria-labelledby="cap-tab-{{ $service->slug }}"
                                >
                                    <div class="ajo-cap-panel-grid">
                                      <div>
                                        <div class="grid gap-8 pb-8 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,0.95fr)] lg:gap-12">
                                            <div class="min-w-0">
                                                <p class="max-w-[46ch] text-base leading-relaxed text-[var(--ink-soft)] sm:text-lg">
                                                    {{ $service->summary }}
                                                </p>

                                                @if (! empty($service->deliverables))
                                                    <p class="mt-6 font-mono text-[10px] tracking-[0.16em] text-[var(--ink-muted)] uppercase">What you get</p>
                                                    <div class="mt-3 flex flex-wrap gap-2">
                                                        @foreach ($service->deliverables as $deliverable)
                                                            <span class="inline-flex items-center gap-2 rounded-full border border-[var(--rule)] bg-[var(--paper-card)] px-3 py-1.5 text-xs font-medium text-[var(--ink)]">
                                                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-[var(--accent)]" aria-hidden="true"></span>
                                                                {{ $deliverable }}
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                @endif

                                                <div class="mt-7 flex flex-wrap items-center gap-4">
                                                    <x-ajocorp.island-button href="{{ route('inquiries.create', ['service' => $service->slug]) }}" icon="arrow-up-right">
                                                        Start a project
                                                    </x-ajocorp.island-button>

                                                    <a
                                                        href="{{ route('projects.index', ['service' => $service->slug]) }}"
                                                        class="ajo-dual-arrow-host inline-flex items-center gap-2.5 text-sm font-medium text-[var(--ink-soft)] transition hover:text-[var(--ink)]"
                                                    >
                                                        <span>See related work</span>
                                                        <span class="ajo-dual-arrow !h-8 !w-8" aria-hidden="true">
                                                            <x-ajocorp.icon name="arrow-right" class="ajo-dual-arrow-lead !h-3.5 !w-3.5" />
                                                            <x-ajocorp.icon name="arrow-right" class="ajo-dual-arrow-trail !h-3.5 !w-3.5" />
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>

                                            <x-ajocorp.flow-plate :nodes="$plate['nodes']" :caption="$plate['caption']" />
                                        </div>
                                      </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Process: obsidian dwell band --}}
    <section id="process" class="ajo-dark-band scroll-mt-0">
        <div class="mx-auto max-w-[var(--container-max)] px-[var(--gutter)] py-16 lg:py-0">
            <div class="flex flex-col gap-5 pt-2 pb-8 lg:flex-row lg:items-end lg:justify-between lg:pt-16" data-reveal>
                <div class="max-w-2xl">
                    <h2 class="text-[clamp(1.8rem,3.4vw,3.05rem)] leading-[1.02] font-bold tracking-[-0.035em]">
                        Three phases, start to handover.
                    </h2>
                    <p class="mt-4 max-w-[46ch] text-base leading-relaxed text-[var(--obsidian-soft)]">
                        Each phase ends with something you can see, use, or read.
                    </p>
                </div>
            </div>

            <div class="ajo-dwell-viewport" data-dwell-viewport>
                <div class="pointer-events-none absolute inset-0" aria-hidden="true" style="background-image: linear-gradient(to right, rgba(255,255,255,0.05) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.05) 1px, transparent 1px); background-size: 64px 64px; mask-image: radial-gradient(ellipse 85% 70% at 55% 45%, black 10%, transparent 82%);"></div>

                <div class="relative flex min-h-[100svh] flex-col justify-between py-10 lg:pt-16 lg:pb-12">
                    <div class="flex items-center justify-between gap-4">
                        <span class="font-mono text-[11px] tracking-[0.16em] text-[var(--obsidian-muted)] uppercase">How a project runs</span>
                        <div class="flex items-center gap-3 font-mono text-[11px] text-[var(--obsidian-soft)]">
                            <span data-dwell-readout>01 / 03</span>
                            <span class="h-1 w-28 overflow-hidden rounded-full bg-white/15">
                                <span data-dwell-progress class="ajo-dwell-progress-bar block h-full w-full bg-[var(--accent-on-dark)]" style="transform: scaleX(0.04);"></span>
                            </span>
                        </div>
                    </div>

                    <div class="grid gap-10 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,0.85fr)] lg:items-center lg:gap-14">
                        <div class="ajo-dwell-stack">
                            @foreach ($steps as $stepIdx => $step)
                                <article
                                    class="ajo-dwell-panel"
                                    data-dwell-panel
                                    data-active="{{ $stepIdx === 0 ? 'true' : 'false' }}"
                                >
                                    <p class="font-mono text-[11px] tracking-[0.16em] text-[var(--accent-on-dark)] uppercase">
                                        Phase {{ $step['index'] }}
                                    </p>
                                    <h3 class="mt-4 text-[clamp(2rem,3.8vw,3.3rem)] leading-[1.02] font-bold tracking-[-0.04em]">
                                        {{ $step['title'] }}
                                    </h3>
                                    <p class="mt-5 max-w-[44ch] text-base leading-relaxed text-[var(--obsidian-soft)] sm:text-lg">
                                        {{ $step['desc'] }}
                                    </p>
                                    <ul class="mt-7 grid gap-2.5 sm:grid-cols-2">
                                        @foreach ($step['artifacts'] as $artifact)
                                            <li class="flex items-start gap-2.5 border-t border-[var(--obsidian-rule)] pt-2.5 text-sm text-[var(--obsidian-soft)]">
                                                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[var(--accent-on-dark)]" aria-hidden="true"></span>
                                                <span>{{ $artifact }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </article>
                            @endforeach
                        </div>

                        <div class="hidden lg:block" aria-hidden="true">
                            <svg viewBox="0 0 300 380" class="w-full max-w-[380px]" fill="none">
                                @foreach ([0, 1, 2] as $nodeIdx)
                                    <path
                                        class="ajo-blueprint-path"
                                        data-blueprint-path="{{ $nodeIdx }}"
                                        d="M150 {{ 92 + $nodeIdx * 112 }} L150 {{ 92 + $nodeIdx * 112 + 34 }}"
                                        stroke="oklch(1 0 0 / 0.5)"
                                        stroke-width="1.4"
                                        vector-effect="non-scaling-stroke"
                                    />
                                    <rect
                                        class="ajo-blueprint-node"
                                        data-blueprint-node="{{ $nodeIdx }}"
                                        data-active="{{ $nodeIdx === 0 ? 'true' : 'false' }}"
                                        x="40"
                                        y="{{ 44 + $nodeIdx * 112 }}"
                                        width="220"
                                        height="48"
                                        rx="8"
                                        fill="oklch(1 0 0 / 0.04)"
                                        stroke="oklch(1 0 0 / 0.2)"
                                        stroke-width="1.2"
                                        vector-effect="non-scaling-stroke"
                                    />
                                    <text x="58" y="{{ 64 + $nodeIdx * 112 }}" fill="oklch(0.7 0.02 250)" font-family="monospace" font-size="9" letter-spacing="1.8">PHASE {{ str_pad((string) ($nodeIdx + 1), 2, '0', STR_PAD_LEFT) }}</text>
                                    <text x="58" y="{{ 80 + $nodeIdx * 112 }}" fill="oklch(0.96 0.008 250)" font-family="monospace" font-size="12">{{ ['Scope', 'Build', 'Handover'][$nodeIdx] }}</text>
                                @endforeach
                            </svg>
                        </div>
                    </div>

                    <div class="hidden items-center justify-between gap-4 border-t border-[var(--obsidian-rule)] pt-4 font-mono text-[10px] tracking-[0.14em] text-[var(--obsidian-muted)] uppercase lg:flex">
                        <span>Scope first</span>
                        <span>Weekly demos</span>
                        <span>Clean handover</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Selected work: asymmetric editorial grid --}}
    <section id="work" class="scroll-mt-24 py-[var(--space-section)]">
        <div class="mx-auto max-w-[var(--container-max)] px-[var(--gutter)]">
            <x-ajocorp.section-header
                title="Selected work."
                description="Systems for operations, membership, and archives."
            >
                <x-ajocorp.island-button href="{{ route('projects.index') }}" variant="secondary" dual-arrow>
                    All work
                </x-ajocorp.island-button>
            </x-ajocorp.section-header>

            @if ($featuredProjects->isEmpty())
                <p class="mt-10 max-w-[50ch] text-[var(--ink-soft)]">
                    Case notes go up as each project is cleared for publication.
                </p>
            @else
                <div class="mt-10 grid gap-x-8 gap-y-14 md:grid-cols-12" data-stagger data-stagger-group>
                    @foreach ($featuredProjects as $index => $project)
                        @php
                            $span = match ($index % 3) {
                                0 => 'md:col-span-7',
                                1 => 'md:col-span-5 md:mt-14',
                                default => 'md:col-span-6 md:col-start-4',
                            };
                        @endphp
                        <div class="{{ $span }} min-w-0">
                            <x-ajocorp.project-card :project="$project" heading-tag="h3" />
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Studio: compact ledger --}}
    <section id="studio" class="scroll-mt-24 border-t border-[var(--rule)] py-[var(--space-section)]">
        <div class="mx-auto max-w-[var(--container-max)] px-[var(--gutter)]">
            <div class="grid gap-10 lg:grid-cols-[minmax(0,0.75fr)_minmax(0,1.25fr)] lg:gap-16">
                <div class="min-w-0">
                    <h2 class="text-[clamp(1.8rem,3.4vw,3.05rem)] leading-[1.02] font-bold tracking-[-0.035em] text-balance">
                        The people you talk to.
                    </h2>
                    <p class="mt-4 max-w-[38ch] text-base leading-relaxed text-[var(--ink-soft)]">
                        One small team in Surabaya. The person who scopes your project also builds it.
                    </p>
                </div>

                <div class="min-w-0">
                    @if ($teamMembers->isEmpty())
                        <p class="text-[var(--ink-soft)]">Team profiles are being updated.</p>
                    @else
                        <div class="border-t border-[var(--rule)]" data-stagger>
                            @foreach ($teamMembers as $member)
                                @php
                                    $avatarUrl = $member->avatarUrl();
                                    $githubUrl = $member->safeGithubUrl();
                                    $linkedinUrl = $member->safeLinkedinUrl();
                                    $initials = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(collect(preg_split('/\s+/', trim($member->name)))->filter()->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode(''), 0, 2));
                                @endphp
                                <article class="grid gap-4 border-b border-[var(--rule)] py-6 sm:grid-cols-[auto_minmax(0,1fr)] sm:gap-6">
                                    @if ($avatarUrl)
                                        <img src="{{ $avatarUrl }}" alt="{{ $member->name }}" loading="lazy" class="h-13 w-13 shrink-0 rounded-[10px] border border-[var(--rule-strong)] object-cover">
                                    @else
                                        <span class="ajo-monogram" aria-hidden="true"><span>{{ $initials ?: 'AJ' }}</span></span>
                                    @endif

                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                                            <h3 class="text-xl font-bold tracking-tight">{{ $member->name }}</h3>
                                            <p class="font-mono text-[11px] tracking-[0.08em] text-[var(--accent)] uppercase">{{ $member->role }}</p>
                                        </div>

                                        @if ($member->bio)
                                            <p class="mt-2.5 max-w-[60ch] text-sm leading-relaxed text-[var(--ink-soft)]">{{ $member->bio }}</p>
                                        @endif

                                        @if ($githubUrl || $linkedinUrl)
                                            <div class="mt-3.5 flex flex-wrap items-center gap-4 text-xs">
                                                @if ($githubUrl)
                                                    <a href="{{ $githubUrl }}" target="_blank" rel="noopener noreferrer" class="ajo-dual-arrow-host inline-flex items-center gap-2 text-[var(--ink-soft)] transition hover:text-[var(--ink)]">
                                                        <span>GitHub</span>
                                                        <span class="ajo-dual-arrow !h-7 !w-7" aria-hidden="true">
                                                            <x-ajocorp.icon name="arrow-right" class="ajo-dual-arrow-lead !h-3 !w-3" />
                                                            <x-ajocorp.icon name="arrow-right" class="ajo-dual-arrow-trail !h-3 !w-3" />
                                                        </span>
                                                    </a>
                                                @endif
                                                @if ($linkedinUrl)
                                                    <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener noreferrer" class="ajo-dual-arrow-host inline-flex items-center gap-2 text-[var(--ink-soft)] transition hover:text-[var(--ink)]">
                                                        <span>LinkedIn</span>
                                                        <span class="ajo-dual-arrow !h-7 !w-7" aria-hidden="true">
                                                            <x-ajocorp.icon name="arrow-right" class="ajo-dual-arrow-lead !h-3 !w-3" />
                                                            <x-ajocorp.icon name="arrow-right" class="ajo-dual-arrow-trail !h-3 !w-3" />
                                                        </span>
                                                    </a>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
