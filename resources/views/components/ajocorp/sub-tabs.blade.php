@props([
    'label' => 'Sub navigation',
])

{{-- Sub menu bar with a sliding thumb (Apex Line subtabs mechanic). --}}
<div {{ $attributes->merge(['class' => 'ajo-subtabs']) }} data-subtabs>
    {{ $slot }}
    <span class="ajo-subtab-thumb" aria-hidden="true" data-subtab-thumb></span>
</div>
