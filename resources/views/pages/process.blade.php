@extends('layouts.app')

@section('title', 'Process · AjoClub')

@section('content')
    @php
        $settings = $settings ?? [];
        $steps = [
            [
                'index' => '01',
                'title' => $settings['workflow_step_1_title'] ?? 'Scope',
                'desc' => $settings['workflow_step_1_desc'] ?? 'We map how your team works today, decide what the system must do, and agree the phases in writing.',
                'artifacts' => ['Workflow map', 'Fixed scope and timeline', 'Cost agreed upfront'],
                'duration' => 'Week 1',
            ],
            [
                'index' => '02',
                'title' => $settings['workflow_step_2_title'] ?? 'Build',
                'desc' => $settings['workflow_step_2_desc'] ?? 'We build in short rounds and show working screens every week or two, so changes stay cheap.',
                'artifacts' => ['Working screens each round', 'Weekly or biweekly demo', 'Changes agreed in writing'],
                'duration' => 'Weeks 2 to 6',
            ],
            [
                'index' => '03',
                'title' => $settings['workflow_step_3_title'] ?? 'Handover',
                'desc' => $settings['workflow_step_3_desc'] ?? 'We test with your team, write the runbook, and hand over the system with full access.',
                'artifacts' => ['Team walkthrough', 'Written runbook', 'Code, data, and access'],
                'duration' => 'Final week',
            ],
        ];
    @endphp

    <x-ajocorp.page-band
        eyebrow="Process"
        title="Three phases, start to handover."
        description="Each phase ends with something you can see, use, or read."
    />

    <section class="py-12 sm:py-20">
        <div class="mx-auto max-w-[var(--container-max)] px-[var(--gutter)]">
            <div class="grid gap-5" data-stagger>
                @foreach ($steps as $index => $step)
                    <article id="phase-{{ $step['index'] }}" class="ajo-phase-card" data-spotlight="true" style="--i:{{ $index }}">
                        <div class="ajo-phase-rail" aria-hidden="true">
                            <span class="ajo-phase-dot">{{ $step['index'] }}</span>
                            @if (! $loop->last)
                                <span class="ajo-phase-line"><i data-phase-line></i></span>
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <p class="font-mono text-[10.5px] tracking-[0.2em] text-[var(--accent)] uppercase">Phase {{ $step['index'] }}</p>
                                <span class="ajo-phase-time">{{ $step['duration'] }}</span>
                            </div>
                            <h2 class="mt-2 text-[clamp(1.8rem,3vw,2.7rem)] leading-[1.02] font-bold tracking-[-0.035em]">
                                {{ $step['title'] }}
                            </h2>
                            <p class="mt-3 max-w-[52ch] text-base leading-relaxed text-[var(--ink-soft)]">
                                {{ $step['desc'] }}
                            </p>
                            <ul class="mt-5 grid gap-2 sm:grid-cols-3">
                                @foreach ($step['artifacts'] as $artifact)
                                    <li class="flex items-start gap-2 border-t border-[var(--rule)] pt-2.5 text-sm text-[var(--ink)]">
                                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[var(--gold)]" aria-hidden="true"></span>
                                        <span>{{ $artifact }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-t border-[var(--rule)] py-12 sm:py-16">
        <div class="mx-auto max-w-[var(--container-max)] px-[var(--gutter)]">
            <x-ajocorp.section-header
                title="What you get at handover."
                description="You own the system, not a subscription to us."
            />
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4" data-stagger>
                @foreach ([
                    ['Code and data', 'Full repository, database, and deployment notes.'],
                    ['Team walkthrough', 'A recorded session with the people who will use it.'],
                    ['Written runbook', 'Deploy steps, backups, and who to call when something breaks.'],
                    ['Handover checklist', 'Every account, key, and document in one list.'],
                ] as [$t, $d])
                    <div class="ajo-handover-tile">
                        <h3 class="text-base font-bold tracking-tight">{{ $t }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[var(--ink-soft)]">{{ $d }}</p>
                    </div>
                @endforeach
            </div>
            <div class="mt-8">
                <x-ajocorp.next-page
                    label="Next"
                    title="Meet the studio"
                    description="The people you talk to."
                    href="{{ route('studio.index') }}"
                />
            </div>
        </div>
    </section>
@endsection
