@props([
    'items' => [],
    'separator' => '·',
    'direction' => 'left',
    'speed' => 'normal',
    'accent' => 'currentColor',
])

@php
    $items = is_array($items) ? array_values($items) : [];
    $direction = $direction === 'right' ? 'right' : 'left';
    $durations = ['slow' => '48s', 'normal' => '28s', 'fast' => '18s'];
    $duration = $durations[$speed] ?? $durations['normal'];
@endphp

<div
    {{ $attributes->class(['tmpl-marquee'])->merge(['style' => '--duration: '.$duration.'; --accent: '.$accent.';']) }}
    role="list"
    data-tmpl-marquee
>
    <div class="tmpl-marquee__track tmpl-marquee__track--{{ $direction }}">
        @foreach ([0, 1] as $copy)
            @foreach ($items as $item)
                <span class="tmpl-marquee__item" role="listitem" @if ($copy === 1) aria-hidden="true" @endif>
                    <span>{{ $item }}</span>
                    <span class="tmpl-marquee__sep" aria-hidden="true">{{ $separator }}</span>
                </span>
            @endforeach
        @endforeach
    </div>
</div>
