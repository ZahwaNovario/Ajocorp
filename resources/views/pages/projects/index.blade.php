@extends('layouts.app')

@section('content')
    <section class="py-16 sm:py-20">
        <div class="mx-auto max-w-6xl px-6">
            <div class="flex flex-col justify-between gap-4 border-b border-white/10 pb-8 sm:flex-row sm:items-end">
                <div>
                    <p class="font-mono text-xs tracking-widest text-[#00b4f0] uppercase">Portfolio Archive</p>
                    <h1 class="mt-2 text-3xl font-semibold tracking-tight text-white">Projects</h1>
                </div>
                <a href="{{ route('inquiries.create') }}" class="rounded-md border border-white/15 bg-white/[0.04] px-4 py-2 text-sm font-medium text-white transition hover:border-[#00b4f0]/60 focus:outline-2 focus:outline-offset-4 focus:outline-[#00b4f0]">
                    Discuss a Project
                </a>
            </div>

            @if ($projects->isEmpty())
                <div class="mt-8 rounded-lg border border-white/10 bg-white/[0.02] p-8 text-sm text-slate-400">
                    Coming soon. No projects have been published yet.
                </div>
            @else
                <div class="mt-8 grid gap-6 md:grid-cols-2">
                    @foreach ($projects as $project)
                        <article class="flex flex-col justify-between rounded-lg border border-white/10 bg-white/[0.02] p-6">
                            <div>
                                <div class="flex items-center justify-between gap-3 text-xs text-slate-400">
                                    <span>{{ $project->client_name ?: 'Coming soon' }}</span>
                                    <span class="rounded border border-white/10 px-2 py-0.5 font-mono uppercase">{{ str_replace('_', ' ', $project->status) }}</span>
                                </div>
                                <h2 class="mt-3 text-xl font-medium text-white">{{ $project->title }}</h2>
                                <p class="mt-2.5 text-sm leading-relaxed text-slate-300">{{ $project->summary }}</p>
                                @if (!empty($project->tech_stack))
                                    <div class="mt-4 flex flex-wrap gap-2">
                                        @foreach ($project->tech_stack as $tech)
                                            <span class="rounded border border-white/10 bg-white/[0.03] px-2.5 py-0.5 font-mono text-xs text-slate-300">{{ $tech }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <div class="mt-6 pt-2">
                                <a href="{{ route('projects.show', $project) }}" class="inline-flex items-center text-sm font-medium text-[#00b4f0] hover:underline focus:outline-2 focus:outline-offset-4 focus:outline-[#00b4f0]">
                                    Read details
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
