@props([
    'label' => 'Next',
    'title',
    'href',
    'description' => null,
])

<a {{ $attributes->merge(['class' => 'ajo-nextpage group']) }} href="{{ $href }}">
    <span class="ajo-nextpage-label font-mono text-[10.5px] tracking-[0.2em] uppercase">{{ $label }}</span>
    <span class="ajo-nextpage-title">{{ $title }}</span>
    @if ($description)
        <span class="ajo-nextpage-desc">{{ $description }}</span>
    @endif
    <span class="ajo-nextpage-lane" aria-hidden="true"><i></i></span>
</a>
