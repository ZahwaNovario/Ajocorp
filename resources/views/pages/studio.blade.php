@extends('layouts.app')

@section('title', 'Studio · AjoClub')

@section('content')
    @php
        $contactLocation = $settings['contact_location'] ?? 'Surabaya, Indonesia';
        $contactEmail = $settings['contact_email'] ?? 'hello@ajocorp.id';
    @endphp

    <x-ajocorp.page-band
        eyebrow="Studio"
        title="The people you talk to."
        description="One small team in {{ $contactLocation }}. The person who scopes your project also builds it."
    />

    <section class="py-12 sm:py-20">
        <div class="mx-auto max-w-[var(--container-max)] px-[var(--gutter)]">
            <div class="grid gap-10 lg:grid-cols-[minmax(0,0.7fr)_minmax(0,1.3fr)] lg:gap-16">
                <div class="min-w-0">
                    <h2 class="text-[clamp(1.6rem,2.6vw,2.4rem)] leading-[1.04] font-bold tracking-[-0.035em]">
                        Direct contact, written decisions.
                    </h2>
                    <p class="mt-4 max-w-[38ch] text-base leading-relaxed text-[var(--ink-soft)]">
                        No account managers between you and the work. Every decision is written down in the project docs.
                    </p>

                    <dl class="mt-8 grid gap-px overflow-hidden rounded-[var(--radius-md)] border border-[var(--rule)] bg-[var(--rule)]">
                        @foreach ([
                            ['Base', $contactLocation],
                            ['Email', $contactEmail],
                            ['Projects', 'Fixed scope, three phases'],
                        ] as [$k, $v])
                            <div class="bg-[var(--paper)] px-4 py-3">
                                <dt class="font-mono text-[10px] tracking-[0.16em] text-[var(--ink-muted)] uppercase">{{ $k }}</dt>
                                <dd class="mt-1 text-sm font-medium">{{ $v }}</dd>
                            </div>
                        @endforeach
                    </dl>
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
                                                    <a href="{{ $githubUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-[var(--ink-soft)] transition hover:text-[var(--ink)]">GitHub</a>
                                                @endif
                                                @if ($linkedinUrl)
                                                    <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-[var(--ink-soft)] transition hover:text-[var(--ink)]">LinkedIn</a>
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

    <section class="border-t border-[var(--rule)] py-12 sm:py-16">
        <div class="mx-auto max-w-[var(--container-max)] px-[var(--gutter)]">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <div class="max-w-xl">
                    <h2 class="text-[clamp(1.6rem,2.6vw,2.4rem)] leading-[1.04] font-bold tracking-[-0.035em]">
                        Tell us what you need built.
                    </h2>
                    <p class="mt-3 text-base leading-relaxed text-[var(--ink-soft)]">
                        Send a short brief. You get a written reply within one business day.
                    </p>
                </div>
                <x-ajocorp.island-button href="{{ route('inquiries.create') }}" magnetic icon="arrow-up-right">
                    Start a project
                </x-ajocorp.island-button>
            </div>
            <div class="mt-8">
                <x-ajocorp.next-page
                    label="See"
                    title="Selected work"
                    description="Systems for operations, membership, and archives."
                    href="{{ route('projects.index') }}"
                />
            </div>
        </div>
    </section>
@endsection
