@props([
    'href' => null,
    'variant' => 'primary',
    'type' => 'button',
    'magnetic' => false,
    'dualArrow' => false,
    'disabled' => false,
    'loading' => false,
    'icon' => null,
])

@php
$classes = $variant === 'primary' ? 'ajo-island-cta' : 'ajo-btn-secondary';
if ($dualArrow) {
    $classes .= ' ajo-dual-arrow-host';
}
@endphp

@if ($href)
    <a
        href="{{ $disabled ? '#' : $href }}"
        @if ($magnetic && ! $disabled) data-magnetic @endif
        @if ($disabled) aria-disabled="true" tabindex="-1" @endif
        {{ $attributes->merge(['class' => $classes]) }}
    >
        @if ($loading)
            <span {{ $attributes->only('data-submit-loading') }}>{{ $loading }}</span>
        @endif

        <span {{ $attributes->only('data-submit-label') }}>{{ $slot }}</span>

        @if ($icon)
            <x-ajocorp.icon :name="$icon" class="h-4 w-4 shrink-0" />
        @elseif ($dualArrow)
            <span class="ajo-dual-arrow ml-1" aria-hidden="true">
                <x-ajocorp.icon name="arrow-right" class="ajo-dual-arrow-lead" />
                <x-ajocorp.icon name="arrow-right" class="ajo-dual-arrow-trail" />
            </span>
        @endif
    </a>
@else
    <button
        type="{{ $type }}"
        @disabled($disabled || $loading)
        @if ($magnetic && ! $disabled && ! $loading) data-magnetic @endif
        @if ($loading) aria-busy="true" @endif
        {{ $attributes->merge(['class' => $classes]) }}
    >
        <span data-submit-label>{{ $slot }}</span>

        @if ($loading)
            <span data-submit-loading class="hidden">{{ $loading }}</span>
        @endif

        @if ($icon)
            <x-ajocorp.icon :name="$icon" class="h-4 w-4 shrink-0" />
        @elseif ($dualArrow)
            <span class="ajo-dual-arrow ml-1" aria-hidden="true">
                <x-ajocorp.icon name="arrow-right" class="ajo-dual-arrow-lead" />
                <x-ajocorp.icon name="arrow-right" class="ajo-dual-arrow-trail" />
            </span>
        @endif
    </button>
@endif
