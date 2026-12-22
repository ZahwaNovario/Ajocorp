@extends('layouts.app')

@section('title', 'Services · AjoClub')

@section('content')
    @php
        $flowPlates = [
            'custom-web-applications' => ['nodes' => ['Request', 'Approval', 'Ledger', 'Reports'], 'caption' => 'One flow from request to report.'],
            'company-community-platforms' => ['nodes' => ['Pages', 'Directory', 'Search', 'Inquiry'], 'caption' => 'Public pages and member data share one structure.'],
            'refactoring-security-hardening' => ['nodes' => ['Audit', 'Rebuild', 'Migrate', 'Handover'], 'caption' => 'Fix the riskiest parts first, while the old system keeps running.'],
        ];
        $defaultFlow = ['nodes' => ['Intake', 'Review', 'Record', 'Report'], 'caption' => 'One flow from first contact to final report.'];
    @endphp

    <x-ajocorp.page-band
        eyebrow="Services"
        title="What we build."
        description="Three services. One way of working."
    />

    <section class="py-12 sm:py-20">
        <div class="mx-auto max-w-[var(--container-max)] px-[var(--gutter)]">
            @if ($services->isEmpty())
                <p class="max-w-[50ch] text-[var(--ink-soft)]">Service notes are being updated. Send a short brief and we will reply either way.</p>
            @else
                <x-ajocorp.sub-tabs label="Service filter">
                    <a href="#top" class="ajo-subtab" role="tab" aria-selected="true" data-subtab>All services</a>
                    @foreach ($services as $service)
                        <a href="#{{ $service->slug }}" class="ajo-subtab" role="tab" aria-selected="false" data-subtab>{{ $service->title }}</a>
                    @endforeach
                </x-ajocorp.sub-tabs>

                <div class="grid gap-5 lg:grid-cols-3" data-stagger>
                    @foreach ($services as $index => $service)
                        @php
                            $plate = $flowPlates[$service->slug] ?? $defaultFlow;
                            $related = $projects->filter(fn ($p) => $p->services->contains('id', $service->id))->take(3);
                        @endphp
                        <article id="{{ $service->slug }}" class="ajo-service-card ajo-tilt group" data-spotlight="true" data-tilt style="--i:{{ $index }}">
                            <div class="flex items-baseline justify-between gap-4">
                                <span class="font-mono text-[10.5px] tracking-[0.18em] text-[var(--ink-muted)] uppercase">0{{ $index + 1 }}</span>
                                <span class="ajo-service-count">{{ $related->count() }} {{ \Illuminate\Support\Str::plural('project', $related->count()) }}</span>
                            </div>

                            <h2 class="mt-4 text-[clamp(1.5rem,2.2vw,2rem)] leading-[1.06] font-bold tracking-[-0.03em]">
                                {{ $service->title }}
                            </h2>
                            <p class="mt-3 text-sm leading-relaxed text-[var(--ink-soft)]">{{ $service->summary }}</p>

                            <div class="mt-5">
                                <x-ajocorp.flow-plate :nodes="$plate['nodes']" :caption="$plate['caption']" compact />
                            </div>

                            @if (! empty($service->deliverables))
                                <div class="mt-5 flex flex-wrap gap-1.5">
                                    @foreach ($service->deliverables as $deliverable)
                                        <span class="rounded-full border border-[var(--rule)] px-2.5 py-1 text-[11px] font-medium text-[var(--ink-soft)]">{{ $deliverable }}</span>
                                    @endforeach
                                </div>
                            @endif

                            <div class="mt-auto flex flex-wrap items-center gap-3 pt-6">
                                <x-ajocorp.island-button href="{{ route('inquiries.create', ['service' => $service->slug]) }}" magnetic>
                                    Start a project
                                </x-ajocorp.island-button>
                                <a href="{{ route('projects.index', ['service' => $service->slug]) }}" class="ajo-dual-arrow-host inline-flex items-center gap-2 text-sm font-medium text-[var(--ink-soft)] transition hover:text-[var(--ink)]">
                                    Related work
                                    <span class="ajo-dual-arrow !h-8 !w-8" aria-hidden="true">
                                        <x-ajocorp.icon name="arrow-right" class="ajo-dual-arrow-lead !h-3.5 !w-3.5" />
                                        <x-ajocorp.icon name="arrow-right" class="ajo-dual-arrow-trail !h-3.5 !w-3.5" />
                                    </span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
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
