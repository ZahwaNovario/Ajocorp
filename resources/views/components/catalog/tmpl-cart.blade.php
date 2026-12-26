@props([
    'storageKey' => 'tmpl-cart',
    'currency' => 'Rp ',
    'shippingFlat' => 0,
    'whatsappPhone' => '6285188627365',
    'whatsappMessagePrefix' => 'Halo, saya mau pesan:',
    'accent' => 'var(--tmpl-accent)',
])

@php
    $phone = preg_replace('/\D+/', '', (string) $whatsappPhone) ?: '6285188627365';
    $shipping = is_numeric($shippingFlat) ? (float) $shippingFlat : 0;
    $uid = 'tmpl-cart-'.strtolower(\Illuminate\Support\Str::random(6));
@endphp

<div
    {{ $attributes->class(['tmpl-cart-root']) }}
    data-tmpl-cart
    data-storage-key="{{ $storageKey }}"
    data-currency="{{ $currency }}"
    data-shipping-flat="{{ $shipping }}"
    data-whatsapp-phone="{{ $phone }}"
    data-whatsapp-prefix="{{ $whatsappMessagePrefix }}"
    data-accent="{{ $accent }}"
    style="--accent: {{ $accent }};"
    hidden
>
    <div class="tmpl-cart-backdrop" data-cart-close></div>

    <aside
        class="tmpl-cart"
        role="dialog"
        aria-modal="true"
        aria-labelledby="{{ $uid }}-title"
        tabindex="-1"
        data-cart-panel
    >
        <header class="tmpl-cart__head">
            <h3 class="tmpl-cart__title" id="{{ $uid }}-title">Keranjang</h3>
            <button
                type="button"
                class="tmpl-cart__close micro-press micro-focus"
                aria-label="Tutup keranjang"
                data-cart-close
                data-micro="ripple"
            >
                <x-catalog.tmpl-icon name="x" />
            </button>
        </header>

        <div class="tmpl-cart__empty" data-cart-empty>
            <x-catalog.tmpl-icon name="shopping-bag" class="tmpl-cart__empty-icon" />
            <p class="tmpl-cart__empty-title">Keranjang kosong.</p>
            <p class="tmpl-cart__empty-sub">Pilih produk dulu, baru lanjut ke sini.</p>
        </div>

        <ul class="tmpl-cart__items" data-cart-items hidden></ul>

        <footer class="tmpl-cart__foot" data-cart-foot hidden>
            <div class="tmpl-cart__row">
                <span>Subtotal</span>
                <span class="tmpl-cart__row-val" data-cart-subtotal>{{ $currency }}0</span>
            </div>
            <div class="tmpl-cart__row" data-cart-shipping-row hidden>
                <span>Ongkir</span>
                <span class="tmpl-cart__row-val" data-cart-shipping>{{ $currency }}0</span>
            </div>
            <div class="tmpl-cart__row tmpl-cart__row--total">
                <span>Total</span>
                <span class="tmpl-cart__row-val" data-cart-total>{{ $currency }}0</span>
            </div>
            <button
                type="button"
                class="tmpl-cart__checkout micro-press micro-glow micro-shine"
                style="background: {{ $accent }}; color: var(--tmpl-accent-fg, white);"
                data-cart-checkout
                data-micro="ripple"
            >Lanjut ke WhatsApp</button>
            <button
                type="button"
                class="tmpl-cart__clear micro-press"
                data-cart-clear
                data-micro="ripple"
            >Kosongkan keranjang</button>
        </footer>
    </aside>
</div>
