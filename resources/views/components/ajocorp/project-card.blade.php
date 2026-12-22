@props([
    'project',
    'headingTag' => 'h3',
])

@php
$thumbnailUrl = $project->thumbnailUrl();
$stack = is_array($project->tech_stack) ? $project->tech_stack : [];
$plateHue = 190 + (crc32((string) $project->slug) % 40);
@endphp

<article class="group relative ajo-tilt ajo-sheen" data-spotlight="true" data-tilt>
    <a href="{{ route('projects.show', $project) }}" class="block border-t border-[var(--rule)] pt-4 focus-visible:outline-none">
        <div class="flex items-baseline justify-between gap-3 font-mono text-[10.5px] tracking-[0.14em] text-[var(--ink-muted)] uppercase">
            <span class="truncate">{{ $project->client_name ?: 'Studio build' }}</span>
            <span>{{ $project->slug }}</span>
        </div>

        <div class="relative mt-3 aspect-[16/10] w-full overflow-hidden rounded-[var(--radius-md)] border border-[var(--rule)]">
            @if ($thumbnailUrl)
                <img
                    src="{{ $thumbnailUrl }}"
                    alt="{{ $project->title }} interface preview"
                    loading="lazy"
                    class="h-full w-full object-cover transition-transform duration-700 ease-[var(--ease-out-land)] group-hover:scale-[1.03]"
                >
            @else
                <div
                    class="ajo-plate h-full w-full"
                    style="--plate-h: {{ $plateHue }};"
                    aria-hidden="true"
                >
                    <div class="ajo-plate-grid"></div>
                    <div class="ajo-plate-scan"></div>
                    <div class="ajo-plate-light"></div>

                    <div class="relative flex h-full flex-col justify-between p-4">
                        <div class="flex items-start justify-between gap-3">
                            <span class="font-mono text-[10px] tracking-[0.16em] text-[var(--obsidian-soft)] uppercase">
                                {{ $project->slug }}
                            </span>
                            <span class="font-display text-3xl font-bold text-white/12">{{ strtoupper(mb_substr($project->title, 0, 2)) }}</span>
                        </div>

                        <div class="ajo-plate-bands space-y-1.5">
                            <div class="ajo-plate-band">
                                <span>Intake</span>
                                <span class="ajo-plate-dots"><i></i><i></i></span>
                            </div>
                            <div class="ajo-plate-band ml-3">
                                <span>Process</span>
                                <span class="text-[9px] tracking-[0.12em]">status</span>
                            </div>
                            <div class="ajo-plate-band ml-6">
                                <span>Report</span>
                                <span class="ajo-plate-dots"><i></i><i></i><i></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="absolute top-3 right-3">
                <x-ajocorp.status-badge :status="$project->status" />
            </div>
        </div>

        <div class="mt-4 flex items-start justify-between gap-4">
            <div class="min-w-0">
                <{{ $headingTag }} class="text-[clamp(1.25rem,2vw,1.7rem)] leading-[1.08] font-bold tracking-[-0.03em] transition-colors duration-300 group-hover:text-[var(--accent)]">
                    {{ $project->title }}
                </{{ $headingTag }}>

                <p class="mt-2 max-w-[48ch] text-sm leading-relaxed text-[var(--ink-soft)]">
                    {{ $project->summary }}
                </p>
            </div>

            <span class="ajo-dual-arrow mt-1" aria-hidden="true">
                <x-ajocorp.icon name="arrow-right" class="ajo-dual-arrow-lead text-[var(--ink)]" />
                <x-ajocorp.icon name="arrow-right" class="ajo-dual-arrow-trail text-[var(--ink-on-accent)]" />
            </span>
        </div>

        @if ($stack !== [])
            <div class="mt-4 flex flex-wrap gap-1.5">
                @foreach (array_slice($stack, 0, 4) as $tech)
                    <span class="rounded-[var(--radius-xs)] border border-[var(--rule)] px-2 py-0.5 font-mono text-[10.5px] text-[var(--ink-soft)]">
                        {{ $tech }}
                    </span>
                @endforeach
            </div>
        @endif
    </a>
</article>
