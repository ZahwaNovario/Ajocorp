import { dispatch, focusWithoutScroll, getFocusable, lockScroll, unlockScroll } from './dom.js';

const instances = [];

function toInteger(value, fallback = 0) {
    const number = Number(value);

    return Number.isFinite(number) ? Math.trunc(number) : fallback;
}

class TemplateCart {
    constructor(root) {
        this.root = root;
        this.storageKey = root.dataset.storageKey || 'tmpl-cart';
        this.currency = root.dataset.currency ?? 'Rp ';
        this.shippingFlat = Math.max(0, Number(root.dataset.shippingFlat || 0) || 0);
        this.phone = (root.dataset.whatsappPhone || '6285188627365').replace(/\D+/g, '');
        this.prefix = root.dataset.whatsappPrefix || 'Halo, saya mau pesan:';

        this.panel = root.querySelector('[data-cart-panel]') || root.querySelector('.tmpl-cart');
        this.listElement = root.querySelector('[data-cart-items]');
        this.emptyElement = root.querySelector('[data-cart-empty]');
        this.footElement = root.querySelector('[data-cart-foot]');
        this.subtotalElement = root.querySelector('[data-cart-subtotal]');
        this.shippingRow = root.querySelector('[data-cart-shipping-row]');
        this.shippingElement = root.querySelector('[data-cart-shipping]');
        this.totalElement = root.querySelector('[data-cart-total]');

        this.isOpen = false;
        this.closeTimer = 0;
        this.lastFocused = null;
        this.items = this.load();
        this.api = null;

        this.bind();
        this.render();
        this.emitChange();
    }

    normalizeItem(raw, fallbackQty = 1) {
        if (!raw || typeof raw !== 'object') {
            return null;
        }

        const id = raw.id !== undefined && raw.id !== null ? String(raw.id) : '';
        const name = raw.name !== undefined && raw.name !== null ? String(raw.name) : '';
        const price = Number(raw.price);

        if (id === '' || name === '' || !Number.isFinite(price)) {
            return null;
        }

        let qty = toInteger(raw.qty ?? fallbackQty, 1);

        if (qty < 1) {
            qty = 1;
        }

        const item = { id, name, price, qty };

        if (raw.variant !== undefined && raw.variant !== null && String(raw.variant) !== '') {
            item.variant = String(raw.variant);
        }

        if (raw.image !== undefined && raw.image !== null && String(raw.image) !== '') {
            item.image = String(raw.image);
        }

        return item;
    }

    normalizeItems(list) {
        if (!Array.isArray(list)) {
            return [];
        }

        return list.map((item) => this.normalizeItem(item)).filter(Boolean);
    }

    load() {
        try {
            const saved = window.localStorage.getItem(this.storageKey);

            if (!saved) {
                return [];
            }

            return this.normalizeItems(JSON.parse(saved));
        } catch {
            return [];
        }
    }

    persist() {
        try {
            window.localStorage.setItem(this.storageKey, JSON.stringify(this.items));
        } catch {
            /* Storage can be full or blocked; the cart still works for this page view. */
        }
    }

    formatMoney(value) {
        return `${this.currency}${Number(value || 0).toLocaleString('id-ID')}`;
    }

    getItems() {
        return this.items.map((item) => ({ ...item }));
    }

    getCount() {
        return this.items.reduce((sum, item) => sum + item.qty, 0);
    }

    subtotal() {
        return this.items.reduce((sum, item) => sum + item.price * item.qty, 0);
    }

    total() {
        return this.subtotal() + this.shippingFlat;
    }

    buildMessage() {
        const lines = [this.prefix, ''];

        for (const item of this.items) {
            const variant = item.variant ? ` (${item.variant})` : '';
            lines.push(`- ${item.name}${variant} x${item.qty}: ${this.formatMoney(item.price * item.qty)}`);
        }

        lines.push('', `Subtotal: ${this.formatMoney(this.subtotal())}`);

        if (this.shippingFlat) {
            lines.push(`Ongkir: ${this.formatMoney(this.shippingFlat)}`);
        }

        lines.push(`Total: ${this.formatMoney(this.total())}`);
        lines.push('', 'Mohon konfirmasi ketersediaan dan ongkir ke alamat saya. Terima kasih!');

        return lines.join('\n');
    }

    emitChange() {
        dispatch('preview:cart-change', {
            storageKey: this.storageKey,
            items: this.getItems(),
            count: this.getCount(),
            subtotal: this.subtotal(),
            total: this.total(),
        });
    }

    render() {
        const items = this.items;

        if (this.emptyElement) {
            this.emptyElement.hidden = items.length > 0;
        }

        if (this.listElement) {
            this.listElement.hidden = items.length === 0;
            this.listElement.textContent = '';

            for (const item of items) {
                this.listElement.appendChild(this.renderItem(item));
            }
        }

        if (this.footElement) {
            this.footElement.hidden = items.length === 0;
        }

        if (this.subtotalElement) {
            this.subtotalElement.textContent = this.formatMoney(this.subtotal());
        }

        if (this.totalElement) {
            this.totalElement.textContent = this.formatMoney(this.total());
        }

        if (this.shippingRow && this.shippingElement) {
            this.shippingRow.hidden = !this.shippingFlat;

            if (this.shippingFlat) {
                this.shippingElement.textContent = this.formatMoney(this.shippingFlat);
            }
        }
    }

    renderItem(item) {
        const row = document.createElement('li');
        row.className = 'tmpl-cart__item';
        row.dataset.cartId = item.id;

        const image = document.createElement('div');
        image.className = 'tmpl-cart__item-img';

        if (item.image) {
            image.style.background = `url(${JSON.stringify(item.image)}) center/cover`;
        }

        const body = document.createElement('div');
        body.className = 'tmpl-cart__item-body';

        const name = document.createElement('p');
        name.className = 'tmpl-cart__item-name';
        name.textContent = item.name;
        body.appendChild(name);

        if (item.variant) {
            const variant = document.createElement('p');
            variant.className = 'tmpl-cart__item-variant';
            variant.textContent = item.variant;
            body.appendChild(variant);
        }

        const price = document.createElement('p');
        price.className = 'tmpl-cart__item-price';
        price.textContent = this.formatMoney(item.price * item.qty);
        body.appendChild(price);

        const controls = document.createElement('div');
        controls.className = 'tmpl-cart__item-qty';

        const minus = document.createElement('button');
        minus.type = 'button';
        minus.className = 'tmpl-cart__qty-btn micro-press';
        minus.setAttribute('aria-label', 'Kurangi');
        minus.dataset.cartAction = 'decrement';
        minus.textContent = '−';
        controls.appendChild(minus);

        const qty = document.createElement('span');
        qty.className = 'tmpl-cart__qty-val';
        qty.textContent = String(item.qty);
        controls.appendChild(qty);

        const plus = document.createElement('button');
        plus.type = 'button';
        plus.className = 'tmpl-cart__qty-btn micro-press';
        plus.setAttribute('aria-label', 'Tambah');
        plus.dataset.cartAction = 'increment';
        plus.textContent = '+';
        controls.appendChild(plus);

        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'tmpl-cart__item-remove micro-press';
        remove.setAttribute('aria-label', 'Hapus');
        remove.dataset.cartAction = 'remove';
        remove.textContent = 'Hapus';
        controls.appendChild(remove);

        body.appendChild(controls);
        row.appendChild(image);
        row.appendChild(body);

        return row;
    }

    bind() {
        this.root.addEventListener('click', (event) => {
            const actionButton = event.target.closest('[data-cart-action]');

            if (actionButton) {
                const row = actionButton.closest('[data-cart-id]');
                const id = row ? row.dataset.cartId : '';
                const item = this.items.find((entry) => entry.id === id);

                if (!item) {
                    return;
                }

                if (actionButton.dataset.cartAction === 'increment') {
                    this.setQty(id, item.qty + 1);
                } else if (actionButton.dataset.cartAction === 'decrement') {
                    this.setQty(id, item.qty - 1);
                } else if (actionButton.dataset.cartAction === 'remove') {
                    this.remove(id);
                }

                return;
            }

            if (event.target.closest('[data-cart-checkout]')) {
                this.checkout();
                return;
            }

            if (event.target.closest('[data-cart-clear]')) {
                this.clear();
                return;
            }

            if (event.target.closest('[data-cart-close]')) {
                event.preventDefault();
                this.close();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (!this.isOpen) {
                return;
            }

            if (event.key === 'Escape') {
                this.close();
                return;
            }

            if (event.key === 'Tab') {
                this.trapFocus(event);
            }
        });
    }

    trapFocus(event) {
        const focusable = getFocusable(this.panel);

        if (!focusable.length) {
            return;
        }

        const first = focusable[0];
        const last = focusable[focusable.length - 1];
        const active = document.activeElement;

        if (event.shiftKey && (active === first || !this.panel.contains(active))) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && active === last) {
            event.preventDefault();
            first.focus();
        }
    }

    open() {
        if (this.isOpen) {
            return;
        }

        window.clearTimeout(this.closeTimer);
        this.isOpen = true;
        this.lastFocused = document.activeElement instanceof HTMLElement ? document.activeElement : null;
        this.root.hidden = false;

        lockScroll();

        window.requestAnimationFrame(() => {
            if (this.isOpen) {
                this.root.classList.add('tmpl-cart-root--open');
            }
        });

        const focusTarget = (this.panel && this.panel.querySelector('[data-cart-close]')) || this.panel;

        if (focusTarget) {
            focusWithoutScroll(focusTarget);
        }

        dispatch('preview:cart-opened', { storageKey: this.storageKey });
    }

    close() {
        if (!this.isOpen) {
            return;
        }

        this.isOpen = false;
        this.root.classList.remove('tmpl-cart-root--open');
        unlockScroll();

        const reducedMotion = typeof window.matchMedia === 'function'
            && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        const hide = () => {
            if (!this.isOpen) {
                this.root.hidden = true;
            }
        };

        if (reducedMotion) {
            hide();
        } else {
            this.closeTimer = window.setTimeout(hide, 300);
        }

        if (this.lastFocused && document.contains(this.lastFocused)) {
            focusWithoutScroll(this.lastFocused);
        }
        this.lastFocused = null;

        dispatch('preview:cart-closed', { storageKey: this.storageKey });
    }

    toggle() {
        if (this.isOpen) {
            this.close();
        } else {
            this.open();
        }
    }

    add(rawItem, options = {}) {
        const qty = toInteger(rawItem && rawItem.qty, 1);
        const item = this.normalizeItem(rawItem, qty < 1 ? 1 : qty);

        if (!item) {
            return null;
        }

        const existing = this.items.find((entry) => entry.id === item.id);

        if (existing) {
            existing.qty += item.qty;
        } else {
            this.items.push(item);
        }

        this.persist();
        this.render();
        this.emitChange();

        if (options.open !== false) {
            this.open();
        }

        return { ...this.items.find((entry) => entry.id === item.id) };
    }

    setItems(list) {
        this.items = this.normalizeItems(list);
        this.persist();
        this.render();
        this.emitChange();
    }

    setQty(id, qty) {
        const nextQty = toInteger(qty, 0);

        if (nextQty < 1) {
            this.remove(id);
            return;
        }

        let changed = false;

        this.items = this.items.map((item) => {
            if (item.id !== String(id)) {
                return item;
            }

            changed = true;

            return { ...item, qty: nextQty };
        });

        if (!changed) {
            return;
        }

        this.persist();
        this.render();
        this.emitChange();
    }

    increment(id) {
        const item = this.items.find((entry) => entry.id === String(id));

        if (item) {
            this.setQty(id, item.qty + 1);
        }
    }

    decrement(id) {
        const item = this.items.find((entry) => entry.id === String(id));

        if (item) {
            this.setQty(id, item.qty - 1);
        }
    }

    remove(id) {
        const next = this.items.filter((item) => item.id !== String(id));

        if (next.length === this.items.length) {
            return;
        }

        this.items = next;
        this.persist();
        this.render();
        this.emitChange();
    }

    clear() {
        if (this.items.length === 0) {
            return;
        }

        this.items = [];
        this.persist();
        this.render();
        this.emitChange();
    }

    checkout() {
        if (this.items.length === 0) {
            return;
        }

        const message = this.buildMessage();
        const url = `https://wa.me/${this.phone}?text=${encodeURIComponent(message)}`;

        dispatch('preview:cart-checkout', { storageKey: this.storageKey, message, url });
        window.open(url, '_blank', 'noopener,noreferrer');
    }

    syncFromStorage() {
        this.items = this.load();
        this.render();
        this.emitChange();
    }
}

function createApi(cart) {
    return {
        get storageKey() {
            return cart.storageKey;
        },
        open: () => cart.open(),
        close: () => cart.close(),
        toggle: () => cart.toggle(),
        add: (item, options) => cart.add(item, options),
        setItems: (items) => cart.setItems(items),
        getItems: () => cart.getItems(),
        setQty: (id, qty) => cart.setQty(id, qty),
        updateQty: (id, qty) => cart.setQty(id, qty),
        increment: (id) => cart.increment(id),
        decrement: (id) => cart.decrement(id),
        remove: (id) => cart.remove(id),
        clear: () => cart.clear(),
        count: () => cart.getCount(),
        getCount: () => cart.getCount(),
        subtotal: () => cart.subtotal(),
        total: () => cart.total(),
        checkout: () => cart.checkout(),
        buildMessage: () => cart.buildMessage(),
        formatMoney: (value) => cart.formatMoney(value),
    };
}

export function initCart() {
    const roots = document.querySelectorAll('[data-tmpl-cart]');

    if (!roots.length) {
        return;
    }

    let defaultCart = null;

    for (const root of roots) {
        if (root.dataset.tmplCartReady === '1') {
            continue;
        }
        root.dataset.tmplCartReady = '1';

        const cart = new TemplateCart(root);
        cart.api = createApi(cart);
        root.__tmplCart = cart;
        instances.push(cart);

        if (!defaultCart) {
            defaultCart = cart;
        }

        window.addEventListener('storage', (event) => {
            if (event.key === cart.storageKey) {
                cart.syncFromStorage();
            }
        });
    }

    const lookup = (key) => instances.find((cart) => cart.storageKey === key) || null;
    const resolve = (key) => lookup(key) || defaultCart;

    if (!defaultCart || !defaultCart.api) {
        return;
    }

    const registry = {
        get: (storageKey) => {
            const cart = lookup(storageKey);

            return cart ? cart.api : null;
        },
        all: () => instances.map((cart) => cart.api),
    };

    window.AjoTemplateCart = Object.assign({}, defaultCart.api, registry);
    window.AjoTemplateCarts = Object.fromEntries(instances.map((cart) => [cart.storageKey, cart.api]));

    document.addEventListener('click', (event) => {
        const openTrigger = event.target.closest('[data-cart-open]');

        if (openTrigger) {
            const key = openTrigger.getAttribute('data-cart-open');
            const target = key && key !== 'true' ? resolve(key) : defaultCart;

            if (target) {
                event.preventDefault();
                target.open();
            }
            return;
        }

        const addTrigger = event.target.closest('[data-cart-add]');

        if (!addTrigger) {
            return;
        }

        const raw = addTrigger.getAttribute('data-cart-add');
        let item = null;

        try {
            item = JSON.parse(raw || '');
        } catch {
            item = null;
        }

        if (!item) {
            return;
        }

        const key = addTrigger.getAttribute('data-cart-target');
        const target = key ? resolve(key) : defaultCart;

        if (!target) {
            return;
        }

        event.preventDefault();
        target.add(item, { open: !addTrigger.hasAttribute('data-cart-no-open') });
    });
}
