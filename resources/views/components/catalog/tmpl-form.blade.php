@props([
    'fields' => [],
    'submitLabel' => 'Kirim',
    'resetLabel' => 'Reset',
    'whatsappPhone' => '6285188627365',
    'whatsappMessagePrefix' => 'Halo, saya ingin menghubungi Anda:',
    'whatsappMessage' => null,
    'accent' => 'var(--tmpl-accent)',
    'note' => null,
])

@php
    $fields = is_array($fields) ? array_values($fields) : [];
    $allowedTypes = ['text', 'email', 'tel', 'textarea', 'select', 'date', 'number'];
    $phone = preg_replace('/\D+/', '', (string) $whatsappPhone) ?: '6285188627365';
    $uid = 'tmpl-form-'.strtolower(\Illuminate\Support\Str::random(8));
    $noteText = $note === null
        ? 'Tekan kirim, kami buka WhatsApp dengan pesan terisi otomatis. Tidak ada data yang disimpan.'
        : (string) $note;
@endphp

<form
    {{ $attributes->class(['tmpl-form'])->merge(['style' => '--accent: '.$accent.';']) }}
    novalidate
    data-tmpl-form
    data-whatsapp-phone="{{ $phone }}"
    data-whatsapp-prefix="{{ $whatsappMessagePrefix }}"
    @if (filled($whatsappMessage)) data-whatsapp-message="{{ $whatsappMessage }}" @endif
>
    @foreach ($fields as $index => $field)
        @php
            if (! is_array($field)) {
                continue;
            }

            $key = (string) ($field['key'] ?? 'field-'.$index);
            $label = (string) ($field['label'] ?? $key);
            $type = in_array($field['type'] ?? 'text', $allowedTypes, true) ? ($field['type'] ?? 'text') : 'text';
            $placeholder = (string) ($field['placeholder'] ?? '');
            $required = (bool) ($field['required'] ?? false);
            $value = (string) ($field['value'] ?? '');
            $options = is_array($field['options'] ?? null) ? $field['options'] : [];
            $fid = $uid.'-'.preg_replace('/[^a-z0-9_-]+/i', '-', $key);
            $errorId = $fid.'-error';
            $inputmode = $type === 'tel' ? 'tel' : ($type === 'email' ? 'email' : ($type === 'number' ? 'decimal' : 'text'));
            $autocomplete = match (true) {
                $type === 'email' => 'email',
                $type === 'tel' => 'tel',
                in_array(strtolower($key), ['name', 'nama', 'fullname', 'full-name'], true) => 'name',
                default => null,
            };
        @endphp

        <div
            class="tmpl-form__field"
            data-tmpl-form-field
            data-field-key="{{ $key }}"
            data-field-label="{{ $label }}"
            data-field-type="{{ $type }}"
            data-field-required="{{ $required ? '1' : '0' }}"
            data-tmpl-form-error="false"
        >
            <label for="{{ $fid }}" class="tmpl-form__label">
                {{ $label }}
                @if ($required)
                    <span class="tmpl-form__req" aria-hidden="true">*</span>
                @endif
            </label>

            @if ($type === 'textarea')
                <textarea
                    id="{{ $fid }}"
                    name="{{ $key }}"
                    rows="3"
                    @if ($placeholder !== '') placeholder="{{ $placeholder }}" @endif
                    @if ($required) required aria-required="true" @endif
                    aria-invalid="false"
                    aria-describedby="{{ $errorId }}"
                    class="tmpl-form__input tmpl-form__input--textarea micro-focus"
                    data-tmpl-form-input
                >{{ $value }}</textarea>
            @elseif ($type === 'select')
                <select
                    id="{{ $fid }}"
                    name="{{ $key }}"
                    @if ($required) required aria-required="true" @endif
                    aria-invalid="false"
                    aria-describedby="{{ $errorId }}"
                    class="tmpl-form__input tmpl-form__input--select micro-focus"
                    data-tmpl-form-input
                >
                    <option value="">{{ $placeholder !== '' ? $placeholder : 'Pilih salah satu' }}</option>
                    @foreach ($options as $option)
                        @php
                            $optionValue = is_array($option) ? (string) ($option['value'] ?? $option['label'] ?? '') : (string) $option;
                            $optionLabel = is_array($option) ? (string) ($option['label'] ?? $optionValue) : (string) $option;
                        @endphp
                        <option value="{{ $optionValue }}" @selected($value !== '' && $value === $optionValue)>{{ $optionLabel }}</option>
                    @endforeach
                </select>
            @else
                <input
                    id="{{ $fid }}"
                    name="{{ $key }}"
                    type="{{ $type }}"
                    value="{{ $value }}"
                    @if ($placeholder !== '') placeholder="{{ $placeholder }}" @endif
                    @if ($required) required aria-required="true" @endif
                    @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
                    inputmode="{{ $inputmode }}"
                    aria-invalid="false"
                    aria-describedby="{{ $errorId }}"
                    class="tmpl-form__input micro-focus"
                    data-tmpl-form-input
                >
            @endif

            <p class="tmpl-form__error" id="{{ $errorId }}" role="alert" hidden></p>
        </div>
    @endforeach

    <div class="tmpl-form__actions">
        <button
            type="submit"
            class="tmpl-form__submit micro-press micro-glow micro-shine"
            style="background: {{ $accent }}; color: var(--tmpl-accent-fg, #fff);"
            data-tmpl-form-submit
            data-idle-label="{{ $submitLabel }}"
            data-busy-label="Mengirim…"
            data-micro="ripple"
        >
            <span data-tmpl-form-submit-label>{{ $submitLabel }}</span>
        </button>
        <button
            type="button"
            class="tmpl-form__reset micro-press micro-focus"
            data-tmpl-form-reset
            data-micro="ripple"
        >{{ $resetLabel }}</button>
    </div>

    @if ($noteText !== '')
        <p class="tmpl-form__note">{{ $noteText }}</p>
    @endif

    <p class="tmpl-sr-only" role="status" aria-live="polite" data-tmpl-form-status></p>
</form>
