@props([
    'src',
    'volume' => 0.4,
    'label' => 'Musik latar',
    'storageKey' => 'tmpl-audio',
    'accent' => 'var(--tmpl-accent)',
])

@php
    $volumeValue = is_numeric($volume) ? max(0, min(1, (float) $volume)) : 0.4;
@endphp

<div
    {{ $attributes->class(['tmpl-audio'])->merge(['style' => '--accent: '.$accent.';']) }}
    data-tmpl-audio
    data-storage-key="{{ $storageKey }}"
    data-volume="{{ $volumeValue }}"
>
    <audio data-audio-element src="{{ $src }}" loop preload="none"></audio>

    <button
        type="button"
        class="tmpl-audio__btn"
        data-audio-toggle
        aria-pressed="false"
        aria-label="Putar musik"
        title="{{ $label }}"
    >
        <span class="tmpl-audio__icon" aria-hidden="true">
            <span class="tmpl-audio__bars" data-audio-bars hidden>
                <span class="tmpl-audio__bar tmpl-audio__bar--1"></span>
                <span class="tmpl-audio__bar tmpl-audio__bar--2"></span>
                <span class="tmpl-audio__bar tmpl-audio__bar--3"></span>
                <span class="tmpl-audio__bar tmpl-audio__bar--4"></span>
            </span>
            <span class="tmpl-audio__icon-off" data-audio-icon-off>
                <x-catalog.tmpl-icon name="volume-x" />
            </span>
        </span>
        <span class="tmpl-audio__label" data-audio-label>Musik</span>
    </button>
</div>
