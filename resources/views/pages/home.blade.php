@extends('layouts.app')

@section('content')
    @php($brandName = $settings['brand_name'] ?? 'Ajocorp')
    @php($eyebrow = $settings['hero_eyebrow'] ?? 'WEB DEVELOPMENT STUDIO / HOMEBASE')
    @php($headline = $settings['hero_headline'] ?? 'Focused web applications engineered from schema to deployment.')
    @php($subheadline = $settings['hero_subheadline'] ?? 'Ajocorp is a small web development team building structured backends, clear interfaces, and maintainable digital products without agency overhead.')
    @php($aboutSummary = $settings['about_summary'] ?? 'We work directly with founders, communities, and organizations to turn rough specifications into reliable web software.')
    @php($steps = [
        ['title' => $settings['workflow_step_1_title'] ?? '01 / Scope & Architecture', 'desc' => $settings['workflow_step_1_desc'] ?? 'Define core user flows, data models, and technical constraints before writing production code.'],
        ['title' => $settings['workflow_step_2_title'] ?? '02 / Iterative Build', 'desc' => $settings['workflow_step_2_desc'] ?? 'Develop backend logic, database migrations, and responsive interfaces in verifiable milestones.'],
        ['title' => $settings['workflow_step_3_title'] ?? '03 / Verification & Handover', 'desc' => $settings['workflow_step_3_desc'] ?? 'Test critical paths, deploy to production infrastructure, and deliver clean repository documentation.'],
    ])

    {{-- Hero section: establishes Ajocorp identity, value proposition, and primary navigation actions --}}
    <section class="border-b border-white/10 py-16 sm:py-24">
        <div class="mx-auto max-w-6xl px-6">
            <p class="font-mono text-xs tracking-widest text-[#00b4f0] uppercase">{{ $eyebrow }}</p>
            <h1 class="mt-4 max-w-3xl text-3xl font-semibold tracking-tight text-white sm:text-5xl">{{ $headline }}</h1>
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-300 sm:text-lg">{{ $subheadline }}</p>
            <div class="mt-8 flex flex-wrap items-center gap-4">
                <a href="{{ route('inquiries.create') }}" class="rounded-md bg-gradient-to-r from-[#00b4f0] via-[#63d471] to-[#d4e134] px-5 py-2.5 text-sm font-semibold text-slate-950 transition hover:opacity-95 focus:outline-2 focus:outline-offset-4 focus:outline-[#00b4f0]">
                    Start a Project Inquiry
                </a>
                <a href="{{ route('projects.index') }}" class="rounded-md border border-white/15 bg-white/[0.03] px-5 py-2.5 text-sm font-medium text-slate-100 transition hover:border-white/30 focus:outline-2 focus:outline-offset-4 focus:outline-[#00b4f0]">
                    Browse Projects
                </a>
            </div>
        </div>
    </section>

    {{-- Services section: lists active web engineering capabilities and deliverables --}}
    <section id="services" class="border-b border-white/10 py-16">
        <div class="mx-auto max-w-6xl px-6">
            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                <div>
                    <p class="font-mono text-xs tracking-widest text-[#63d471] uppercase">Capabilities</p>
                    <h2 class="mt-2 text-2xl font-semibold tracking-tight text-white">Services</h2>
                </div>
                <a href="{{ route('inquiries.create') }}" class="text-sm text-slate-300 underline decoration-white/25 underline-offset-4 transition hover:text-white">Request scope estimate</a>
            </div>

            @if ($services->isEmpty())
                <div class="mt-8 rounded-lg border border-white/10 bg-white/[0.02] p-6 text-sm text-slate-400">
                    Coming soon. Service offerings are currently being updated.
                </div>
            @else
                <div class="mt-8 grid gap-6 md:grid-cols-3">
                    @foreach ($services as $service)
                        <article class="flex flex-col justify-between rounded-lg border border-white/10 bg-white/[0.02] p-6">
                            <div>
                                <h3 class="text-lg font-medium text-white">{{ $service->title }}</h3>
                                <p class="mt-2.5 text-sm leading-relaxed text-slate-300">{{ $service->summary }}</p>
                                @if (!empty($service->deliverables))
                                    <ul class="mt-4 space-y-2 border-t border-white/10 pt-4 text-xs text-slate-300">
                                        @foreach ($service->deliverables as $item)
                                            <li class="flex items-start gap-2">
                                                <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-[#63d471]"></span>
                                                <span>{{ $item }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Workflow section: presents the three-stage engineering and delivery sequence --}}
    <section id="workflow" class="border-b border-white/10 py-16">
        <div class="mx-auto max-w-6xl px-6">
            <p class="font-mono text-xs tracking-widest text-[#d4e134] uppercase">Delivery Process</p>
            <h2 class="mt-2 text-2xl font-semibold tracking-tight text-white">How We Work</h2>
            <div class="mt-8 grid gap-6 md:grid-cols-3">
                @foreach ($steps as $step)
                    <article class="rounded-lg border border-white/10 bg-white/[0.02] p-6">
                        <h3 class="font-mono text-sm font-semibold text-white">{{ $step['title'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-300">{{ $step['desc'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Featured projects section: highlights selected portfolio items or honest placeholders --}}
    <section class="border-b border-white/10 py-16">
        <div class="mx-auto max-w-6xl px-6">
            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                <div>
                    <p class="font-mono text-xs tracking-widest text-[#00b4f0] uppercase">Selected Work</p>
                    <h2 class="mt-2 text-2xl font-semibold tracking-tight text-white">Featured Projects</h2>
                </div>
                <a href="{{ route('projects.index') }}" class="text-sm text-slate-300 underline decoration-white/25 underline-offset-4 transition hover:text-white">View all projects</a>
            </div>

            @if ($featuredProjects->isEmpty())
                <div class="mt-8 rounded-lg border border-white/10 bg-white/[0.02] p-6 text-sm text-slate-400">
                    Coming soon. Portfolio case studies will be published as they are verified.
                </div>
            @else
                <div class="mt-8 grid gap-6 md:grid-cols-2">
                    @foreach ($featuredProjects as $project)
                        <article class="flex flex-col justify-between rounded-lg border border-white/10 bg-white/[0.02] p-6">
                            <div>
                                <div class="flex items-center justify-between gap-3 text-xs text-slate-400">
                                    <span>{{ $project->client_name ?: 'Coming soon' }}</span>
                                    <span class="rounded border border-white/10 px-2 py-0.5 font-mono uppercase">{{ str_replace('_', ' ', $project->status) }}</span>
                                </div>
                                <h3 class="mt-3 text-lg font-medium text-white">{{ $project->title }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-300">{{ $project->summary }}</p>
                                @if (!empty($project->tech_stack))
                                    <div class="mt-4 flex flex-wrap gap-2">
                                        @foreach ($project->tech_stack as $tech)
                                            <span class="rounded border border-white/10 bg-white/[0.03] px-2.5 py-0.5 font-mono text-xs text-slate-300">{{ $tech }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <div class="mt-6 pt-2">
                                <a href="{{ route('projects.show', $project) }}" class="inline-flex items-center text-sm font-medium text-[#00b4f0] transition hover:underline focus:outline-2 focus:outline-offset-4 focus:outline-[#00b4f0]">
                                    Inspect case study
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- About & Team section: introduces Ajocorp team background and members --}}
    <section id="about" class="py-16">
        <div class="mx-auto max-w-6xl px-6">
            <p class="font-mono text-xs tracking-widest text-[#63d471] uppercase">About {{ $brandName }}</p>
            <h2 class="mt-2 text-2xl font-semibold tracking-tight text-white">Team &amp; Working Style</h2>
            <p class="mt-4 max-w-3xl text-sm leading-relaxed text-slate-300 sm:text-base">{{ $aboutSummary }}</p>

            @if ($teamMembers->isEmpty())
                <div class="mt-8 rounded-lg border border-white/10 bg-white/[0.02] p-6 text-sm text-slate-400">
                    Coming soon. Team profiles will be added here.
                </div>
            @else
                <div class="mt-8 grid gap-6 md:grid-cols-2">
                    @foreach ($teamMembers as $member)
                        <article class="rounded-lg border border-white/10 bg-white/[0.02] p-6">
                            <h3 class="text-base font-medium text-white">{{ $member->name }}</h3>
                            <p class="mt-1 font-mono text-xs text-slate-400">{{ $member->role }}</p>
                            <p class="mt-3 text-sm leading-relaxed text-slate-300">{{ $member->bio }}</p>
                            @php($githubUrl = \Illuminate\Support\Str::sanitizeUrl((string) $member->github_url))
                            @php($linkedinUrl = \Illuminate\Support\Str::sanitizeUrl((string) $member->linkedin_url))
                            @if ($githubUrl || $linkedinUrl)
                                <div class="mt-4 flex items-center gap-4 text-xs">
                                    @if ($githubUrl)
                                        <a href="{{ $githubUrl }}" target="_blank" rel="noopener noreferrer" class="text-[#00b4f0] hover:underline focus:outline-2 focus:outline-offset-4 focus:outline-[#00b4f0]">GitHub</a>
                                    @endif
                                    @if ($linkedinUrl)
                                        <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener noreferrer" class="text-[#00b4f0] hover:underline focus:outline-2 focus:outline-offset-4 focus:outline-[#00b4f0]">LinkedIn</a>
                                    @endif
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
