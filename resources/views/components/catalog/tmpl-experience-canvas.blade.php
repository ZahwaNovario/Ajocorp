@props([
    'preset' => 'sphere',
    'accent' => 'var(--tmpl-accent)',
    'intensity' => 'balanced',
    'label' => 'AjoClub 3D scene',
    'enabled' => true,
])

@php
    $presets = ['sphere', 'particle-morph', 'orbit-product', 'shader-portal', 'case-timeline', 'cinematic-scroll'];
    $preset = in_array($preset, $presets, true) ? $preset : 'sphere';
    $intensity = in_array($intensity, ['calm', 'balanced', 'immersive'], true) ? $intensity : 'balanced';
    $isEnabled = filter_var($enabled, FILTER_VALIDATE_BOOL);
@endphp

<div
    {{ $attributes->class(['experience-canvas', 'tmpl-canvas-host']) }}
    data-experience-canvas
    data-preset="{{ $preset }}"
    data-accent="{{ $accent }}"
    data-intensity="{{ $intensity }}"
    data-label="{{ $label }}"
    data-enabled="{{ $isEnabled ? '1' : '0' }}"
    role="img"
    aria-label="{{ $label }}"
>
    <div class="experience-fallback" data-experience-fallback aria-hidden="true">
        <div class="fallback-orb"></div>
        <div class="fallback-ring"></div>
    </div>
</div>
