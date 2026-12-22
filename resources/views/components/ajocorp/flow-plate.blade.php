@props([
    'nodes' => [],
    'caption' => null,
    'compact' => false,
])

@php
    $nodes = array_values(array_filter((array) $nodes));
    $count = max(1, count($nodes));
@endphp

<div {{ $attributes->merge(['class' => 'ajo-flow'.($compact ? ' ajo-flow-compact' : '')]) }} aria-hidden="true">
    <div class="ajo-flow-head">
        <span>How it works</span>
        <span class="ajo-flow-count">{{ str_pad((string) count($nodes), 2, '0', STR_PAD_LEFT) }} steps</span>
    </div>

    <ol class="ajo-flow-track">
        @foreach ($nodes as $i => $node)
            <li class="ajo-flow-node" style="--n: {{ $i }}; --total: {{ $count }};">
                <span class="ajo-flow-index">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                <span class="ajo-flow-label">{{ $node }}</span>
                <span class="ajo-flow-pulse"></span>
            </li>
        @endforeach
    </ol>

    @if ($caption && ! $compact)
        <p class="ajo-flow-caption">{{ $caption }}</p>
    @endif
</div>
