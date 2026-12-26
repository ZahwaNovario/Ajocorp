@props([
    'images' => [],
    'title' => null,
    'openIndex' => -1,
    'id' => null,
])

@php
    $normalizedImages = [];
    foreach ((array) $images as $image) {
        if (is_string($image)) {
            $normalizedImages[] = ['src' => $image, 'alt' => '', 'caption' => ''];

            continue;
        }

        if (is_array($image)) {
            $normalizedImages[] = [
                'src' => (string) ($image['src'] ?? ''),
                'alt' => (string) ($image['alt'] ?? ''),
                'caption' => (string) ($image['caption'] ?? ''),
            ];
        }
    }

    $count = count($normalizedImages);
    $uid = is_string($id) && $id !== '' ? $id : 'tmpl-lb-'.strtolower(\Illuminate\Support\Str::random(6));
    $imagesJson = json_encode($normalizedImages, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    $startIndex = is_numeric($openIndex) ? (int) $openIndex : -1;
    $titleText = filled($title) ? (string) $title : null;
@endphp

<div
    {{ $attributes->class(['tmpl-lb']) }}
    id="{{ $uid }}"
    data-tmpl-lightbox
    data-lightbox-id="{{ $uid }}"
    data-lightbox-count="{{ $count }}"
    data-lightbox-open-index="{{ $startIndex }}"
    role="dialog"
    aria-modal="true"
    aria-label="{{ $titleText !== null ? 'Galeri gambar '.$titleText : 'Galeri gambar' }}"
    hidden
>
    <button
        type="button"
        class="tmpl-lb__close micro-press micro-focus"
        aria-label="Tutup"
        data-lb-close
        data-micro="ripple"
    >
        <x-catalog.tmpl-icon name="x" />
    </button>

    <button
        type="button"
        class="tmpl-lb__nav tmpl-lb__nav--prev micro-press micro-focus"
        aria-label="Gambar sebelumnya"
        data-lb-prev
        data-micro="ripple"
        hidden
    >
        <x-catalog.tmpl-icon name="chevron-left" />
    </button>

    <button
        type="button"
        class="tmpl-lb__nav tmpl-lb__nav--next micro-press micro-focus"
        aria-label="Gambar berikutnya"
        data-lb-next
        data-micro="ripple"
        hidden
    >
        <x-catalog.tmpl-icon name="chevron-right" />
    </button>

    <div class="tmpl-lb__stage" data-lb-stage>
        <img src="" alt="" class="tmpl-lb__img" data-lb-img draggable="false" hidden>

        <div class="tmpl-lb__placeholder" data-lb-placeholder hidden>
            <span class="tmpl-lb__placeholder-label" data-lb-placeholder-label></span>
        </div>
    </div>

    <footer class="tmpl-lb__footer">
        <div>
            @if ($titleText !== null)
                <p class="tmpl-lb__title">{{ $titleText }}</p>
            @endif
            <p class="tmpl-lb__caption" data-lb-caption hidden></p>
        </div>
        <p class="tmpl-lb__counter" data-lb-counter>0 / {{ $count }}</p>
    </footer>

    <script type="application/json" data-lb-images>{!! $imagesJson !!}</script>
</div>
