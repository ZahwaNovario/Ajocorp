@props([
    'location' => 'Surabaya, Indonesia',
])

@php
$layers = [
    [
        'key' => 'records',
        'index' => '01',
        'label' => 'Records',
        'chip' => 'What the system keeps',
        'note' => 'Every screen reads from the same records. No second spreadsheet to keep in sync.',
        'rows' => [
            ['Orders', 'status · items · dates', false],
            ['Stock', 'quantity · location · movements', false],
            ['Invoices', 'amount · due date · paid', true],
        ],
    ],
    [
        'key' => 'rules',
        'index' => '02',
        'label' => 'Rules',
        'chip' => 'What the system enforces',
        'note' => 'Rules live in one place, so the same approval applies on every screen.',
        'rows' => [
            ['Who sees what', 'by role and team', false],
            ['Approval limits', 'by amount or branch', false],
            ['Deadlines', 'reminders and escalations', true],
        ],
    ],
    [
        'key' => 'screens',
        'index' => '03',
        'label' => 'Screens',
        'chip' => 'What your team uses',
        'note' => 'Screens built around the tasks your team repeats, not around a database.',
        'rows' => [
            ['Admin dashboard', 'daily queues · search', false],
            ['Reports', 'export to spreadsheet or PDF', false],
            ['Client portal', 'forms · status · history', true],
        ],
    ],
];
@endphp

<div class="ajo-map" data-system-map data-spotlight="true">
    <div class="ajo-map-grid" aria-hidden="true"></div>
    <div class="ajo-map-glow" aria-hidden="true"></div>

    <div class="relative p-5 sm:p-6">
        <div class="flex items-center justify-between gap-3">
            <p class="font-mono text-[10px] tracking-[0.2em] text-[var(--obsidian-muted)] uppercase">How a system works</p>
            <p class="font-mono text-[10px] tracking-[0.2em] text-[var(--accent-on-dark)] uppercase">One flow</p>
        </div>

        <div class="mt-4 flex flex-wrap gap-1.5" role="tablist" aria-label="Parts of a system">
            @foreach ($layers as $i => $layer)
                <button
                    type="button"
                    role="tab"
                    id="map-tab-{{ $layer['key'] }}"
                    aria-controls="map-layer-{{ $layer['key'] }}"
                    aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
                    tabindex="{{ $i === 0 ? '0' : '-1' }}"
                    data-map-tab
                    data-map-target="{{ $layer['key'] }}"
                    class="ajo-map-tab"
                >
                    <span class="opacity-60">{{ $layer['index'] }}</span>
                    {{ $layer['label'] }}
                </button>
            @endforeach
        </div>

        <div class="mt-4 space-y-2">
            @foreach ($layers as $i => $layer)
                <section
                    id="map-layer-{{ $layer['key'] }}"
                    role="tabpanel"
                    aria-labelledby="map-tab-{{ $layer['key'] }}"
                    data-map-layer="{{ $layer['key'] }}"
                    data-active="{{ $i === 0 ? 'true' : 'false' }}"
                    class="ajo-map-layer"
                >
                    <div>
                        <div class="border-b border-[var(--obsidian-rule)] pb-3">
                            <span class="font-mono text-[10px] tracking-[0.14em] text-[var(--obsidian-muted)] uppercase">{{ $layer['chip'] }}</span>
                            <div class="mt-2.5 space-y-1.5">
                                @foreach ($layer['rows'] as $r => [$left, $right, $accent])
                                    <div class="ajo-map-row" style="--r: {{ $r }};" @if ($accent) data-accent="true" @endif>
                                        <span>{{ $left }}</span>
                                        <span class="text-right opacity-80">{{ $right }}</span>
                                    </div>
                                @endforeach
                            </div>
                            <p class="ajo-map-note">{{ $layer['note'] }}</p>
                        </div>
                    </div>
                </section>
            @endforeach
        </div>

        <div class="mt-4 flex items-center justify-between gap-3 font-mono text-[10px] tracking-[0.14em] text-[var(--obsidian-muted)] uppercase">
            <span class="flex items-center gap-2">
                <span class="ajo-map-runner" aria-hidden="true"><i></i></span>
                Records → Rules → Screens
            </span>
            <span>{{ $location }}</span>
        </div>
    </div>

    <div class="ajo-map-belt" aria-hidden="true">
        <span>Orders</span><i></i><span>Stock</span><i></i><span>Invoices</span><i></i><span>Approvals</span><i></i><span>Reports</span><i></i>
        <span>Orders</span><i></i><span>Stock</span><i></i><span>Invoices</span><i></i><span>Approvals</span><i></i><span>Reports</span><i></i>
    </div>
</div>
