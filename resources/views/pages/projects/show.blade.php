@extends('layouts.app')

@section('content')
    <section class="py-16 sm:py-20">
        <div class="mx-auto max-w-4xl px-6">
            <a href="{{ route('projects.index') }}" class="inline-flex items-center text-sm text-slate-400 transition hover:text-white focus:outline-2 focus:outline-offset-4 focus:outline-[#00b4f0]">
                &larr; Back to Projects
            </a>

            <div class="mt-6 border-b border-white/10 pb-8">
                <div class="flex flex-wrap items-center justify-between gap-3 text-xs text-slate-400">
                    <span>Client: {{ $project->client_name ?: 'Coming soon' }}</span>
                    <span class="rounded border border-white/10 px-2.5 py-0.5 font-mono uppercase">{{ str_replace('_', ' ', $project->status) }}</span>
                </div>
                <h1 class="mt-3 text-3xl font-semibold tracking-tight text-white sm:text-4xl">{{ $project->title }}</h1>
                <p class="mt-4 text-base leading-relaxed text-slate-300">{{ $project->summary }}</p>

                @if (!empty($project->tech_stack))
                    <div class="mt-6 flex flex-wrap gap-2">
                        @foreach ($project->tech_stack as $tech)
                            <span class="rounded border border-white/10 bg-white/[0.03] px-2.5 py-1 font-mono text-xs text-slate-300">{{ $tech }}</span>
                        @endforeach
                    </div>
                @endif

                @php($liveUrl = \Illuminate\Support\Str::sanitizeUrl((string) $project->live_url))
                @php($repoUrl = \Illuminate\Support\Str::sanitizeUrl((string) $project->repo_url))
                @if ($liveUrl || $repoUrl)
                    <div class="mt-6 flex flex-wrap items-center gap-4 text-sm">
                        @if ($liveUrl)
                            <a href="{{ $liveUrl }}" target="_blank" rel="noopener noreferrer" class="rounded-md border border-white/15 bg-white/[0.04] px-4 py-2 font-medium text-white transition hover:border-[#00b4f0]/60 focus:outline-2 focus:outline-offset-4 focus:outline-[#00b4f0]">Live Site</a>
                        @endif
                        @if ($repoUrl)
                            <a href="{{ $repoUrl }}" target="_blank" rel="noopener noreferrer" class="rounded-md border border-white/15 bg-white/[0.04] px-4 py-2 font-medium text-white transition hover:border-[#00b4f0]/60 focus:outline-2 focus:outline-offset-4 focus:outline-[#00b4f0]">Repository</a>
                        @endif
                    </div>
                @endif
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-2">
                <article class="rounded-lg border border-white/10 bg-white/[0.02] p-6">
                    <h2 class="font-mono text-xs tracking-widest text-[#00b4f0] uppercase">Challenge</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-300">{{ $project->challenge ?: 'Coming soon.' }}</p>
                </article>
                <article class="rounded-lg border border-white/10 bg-white/[0.02] p-6">
                    <h2 class="font-mono text-xs tracking-widest text-[#63d471] uppercase">Solution</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-300">{{ $project->solution ?: 'Coming soon.' }}</p>
                </article>
            </div>
        </div>
    </section>
@endsection
