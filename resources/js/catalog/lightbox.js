import { dispatch, focusWithoutScroll, getFocusable, lockScroll, unlockScroll } from './dom.js';

const instances = [];

class TemplateLightbox {
    constructor(root) {
        this.root = root;
        this.id = root.dataset.lightboxId || root.id || '';
        this.images = this.readImages();
        this.index = -1;
        this.isOpen = false;
        this.lastFocused = null;
        this.zoom = 1;
        this.lastZoom = 1;
        this.pinchStart = 0;
        this.api = null;

        this.elements = {
            close: root.querySelector('[data-lb-close]'),
            prev: root.querySelector('[data-lb-prev]'),
            next: root.querySelector('[data-lb-next]'),
            stage: root.querySelector('[data-lb-stage]'),
            image: root.querySelector('[data-lb-img]'),
            placeholder: root.querySelector('[data-lb-placeholder]'),
            placeholderLabel: root.querySelector('[data-lb-placeholder-label]'),
            caption: root.querySelector('[data-lb-caption]'),
            counter: root.querySelector('[data-lb-counter]'),
        };

        this.bind();

        const initialIndex = Number.parseInt(root.dataset.lightboxOpenIndex || '-1', 10);

        if (Number.isInteger(initialIndex) && initialIndex >= 0) {
            this.open(initialIndex);
        }
    }

    readImages() {
        const script = this.root.querySelector('script[data-lb-images]');

        if (!script) {
            return [];
        }

        try {
            const parsed = JSON.parse(script.textContent || '[]');

            if (!Array.isArray(parsed)) {
                return [];
            }

            return parsed.map((image) => {
                if (typeof image === 'string') {
                    return { src: image, alt: '', caption: '' };
                }

                return {
                    src: String(image && image.src !== undefined && image.src !== null ? image.src : ''),
                    alt: String(image && image.alt !== undefined && image.alt !== null ? image.alt : ''),
                    caption: String(image && image.caption !== undefined && image.caption !== null ? image.caption : ''),
                };
            });
        } catch {
            return [];
        }
    }

    bind() {
        const { close, prev, next, image } = this.elements;

        if (close) {
            close.addEventListener('click', (event) => {
                event.stopPropagation();
                this.close();
            });
        }

        if (prev) {
            prev.addEventListener('click', (event) => {
                event.stopPropagation();
                this.prev();
            });
        }

        if (next) {
            next.addEventListener('click', (event) => {
                event.stopPropagation();
                this.next();
            });
        }

        this.root.addEventListener('click', (event) => {
            if (event.target === this.root) {
                this.close();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (this.isOpen) {
                this.onKeydown(event);
            }
        });

        if (image) {
            image.addEventListener('load', () => {
                if (this.isOpen && image.getAttribute('src')) {
                    image.hidden = false;
                    if (this.elements.placeholder) {
                        this.elements.placeholder.hidden = true;
                    }
                }
            });

            image.addEventListener('error', () => {
                if (this.isOpen && this.images[this.index]) {
                    this.showPlaceholder(this.images[this.index]);
                }
            });
        }

        this.bindPinch();
    }

    onKeydown(event) {
        if (event.key === 'Escape') {
            event.preventDefault();
            this.close();
        } else if (event.key === 'ArrowRight') {
            event.preventDefault();
            this.next();
        } else if (event.key === 'ArrowLeft') {
            event.preventDefault();
            this.prev();
        } else if (event.key === 'Home') {
            event.preventDefault();
            this.goTo(0);
        } else if (event.key === 'End') {
            event.preventDefault();
            this.goTo(this.images.length - 1);
        } else if (event.key === 'Tab') {
            this.trapFocus(event);
        }
    }

    trapFocus(event) {
        const focusable = getFocusable(this.root);

        if (!focusable.length) {
            return;
        }

        const first = focusable[0];
        const last = focusable[focusable.length - 1];
        const active = document.activeElement;

        if (event.shiftKey && (active === first || !this.root.contains(active))) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && active === last) {
            event.preventDefault();
            first.focus();
        }
    }

    bindPinch() {
        const { image } = this.elements;

        this.root.addEventListener('touchstart', (event) => {
            if (event.touches.length === 2) {
                const dx = event.touches[0].clientX - event.touches[1].clientX;
                const dy = event.touches[0].clientY - event.touches[1].clientY;
                this.pinchStart = Math.hypot(dx, dy);
            }
        }, { passive: true });

        this.root.addEventListener('touchmove', (event) => {
            if (event.touches.length === 2 && this.pinchStart > 0 && image && !image.hidden) {
                const dx = event.touches[0].clientX - event.touches[1].clientX;
                const dy = event.touches[0].clientY - event.touches[1].clientY;
                const distance = Math.hypot(dx, dy);
                const ratio = distance / this.pinchStart;
                this.zoom = Math.max(1, Math.min(3, this.lastZoom * ratio));
                image.style.transform = `scale(${this.zoom})`;
            }
        }, { passive: true });

        this.root.addEventListener('touchend', () => {
            this.lastZoom = this.zoom;
            this.pinchStart = 0;
        }, { passive: true });
    }

    showPlaceholder(image) {
        const { image: imageElement, placeholder, placeholderLabel } = this.elements;

        if (imageElement) {
            imageElement.hidden = true;
        }

        if (placeholder) {
            placeholder.hidden = false;
        }

        if (placeholderLabel) {
            placeholderLabel.textContent = (image && (image.alt || image.caption))
                || `Foto ${String(this.index + 1).padStart(2, '0')}`;
        }
    }

    update() {
        const image = this.images[this.index];

        if (!image) {
            return;
        }

        const { image: imageElement, placeholder, placeholderLabel, caption, counter, prev, next } = this.elements;

        this.zoom = 1;
        this.lastZoom = 1;
        this.pinchStart = 0;

        if (placeholderLabel) {
            placeholderLabel.textContent = image.alt || image.caption || `Foto ${String(this.index + 1).padStart(2, '0')}`;
        }

        if (imageElement) {
            imageElement.style.transform = 'scale(1)';

            if (image.src.trim() !== '') {
                if (imageElement.getAttribute('src') !== image.src) {
                    imageElement.setAttribute('src', image.src);
                }

                imageElement.alt = image.alt || '';
                imageElement.hidden = false;

                if (placeholder) {
                    placeholder.hidden = true;
                }
            } else {
                imageElement.removeAttribute('src');
                this.showPlaceholder(image);
            }
        } else {
            this.showPlaceholder(image);
        }

        if (caption) {
            caption.textContent = image.caption || '';
            caption.hidden = !image.caption;
        }

        if (counter) {
            counter.textContent = `${this.index + 1} / ${this.images.length}`;
        }

        if (prev) {
            prev.hidden = this.index <= 0;
        }

        if (next) {
            next.hidden = this.index >= this.images.length - 1;
        }

        this.root.setAttribute('aria-label', `Gambar ${this.index + 1} dari ${this.images.length}`);

        dispatch('preview:lightbox-change', {
            id: this.id,
            index: this.index,
            image: { ...image },
        });
    }

    open(index = 0) {
        if (!this.images.length) {
            return;
        }

        let nextIndex = Number.isInteger(index) ? index : 0;
        nextIndex = Math.max(0, Math.min(this.images.length - 1, nextIndex));

        const wasOpen = this.isOpen;
        this.index = nextIndex;

        if (!wasOpen) {
            this.isOpen = true;
            this.lastFocused = document.activeElement instanceof HTMLElement ? document.activeElement : null;
            this.root.hidden = false;
            lockScroll();

            if (this.elements.close) {
                focusWithoutScroll(this.elements.close);
            }
        }

        this.update();
    }

    close() {
        if (!this.isOpen) {
            return;
        }

        this.isOpen = false;
        this.root.hidden = true;
        unlockScroll();

        if (this.lastFocused && document.contains(this.lastFocused)) {
            focusWithoutScroll(this.lastFocused);
        }
        this.lastFocused = null;

        dispatch('preview:lightbox-closed', { id: this.id, index: this.index });
        this.index = -1;
    }

    goTo(index) {
        if (!this.isOpen || !this.images.length) {
            return;
        }

        const nextIndex = Math.max(0, Math.min(this.images.length - 1, Number(index) || 0));

        if (nextIndex === this.index) {
            return;
        }

        this.index = nextIndex;
        this.update();
    }

    next() {
        if (!this.isOpen || this.index >= this.images.length - 1) {
            return;
        }

        this.index += 1;
        this.update();
    }

    prev() {
        if (!this.isOpen || this.index <= 0) {
            return;
        }

        this.index -= 1;
        this.update();
    }
}

function createApi(lightbox) {
    return {
        id: lightbox.id,
        open: (index = 0) => lightbox.open(index),
        close: () => lightbox.close(),
        next: () => lightbox.next(),
        prev: () => lightbox.prev(),
        goTo: (index) => lightbox.goTo(index),
        getIndex: () => lightbox.index,
        isOpen: () => lightbox.isOpen,
        images: () => lightbox.images.map((image) => ({ ...image })),
    };
}

export function initLightboxes() {
    const roots = document.querySelectorAll('[data-tmpl-lightbox]');

    if (!roots.length) {
        return;
    }

    let defaultLightbox = null;

    for (const root of roots) {
        if (root.dataset.tmplLightboxReady === '1') {
            continue;
        }
        root.dataset.tmplLightboxReady = '1';

        const lightbox = new TemplateLightbox(root);
        lightbox.api = createApi(lightbox);
        root.__tmplLightbox = lightbox;
        instances.push(lightbox);

        if (!defaultLightbox) {
            defaultLightbox = lightbox;
        }
    }

    const find = (key) => {
        if (key === undefined || key === null || key === '') {
            return defaultLightbox;
        }

        if (typeof key === 'number') {
            return instances[key] || defaultLightbox;
        }

        return instances.find((lightbox) => lightbox.id === key) || defaultLightbox;
    };

    if (defaultLightbox) {
        window.AjoTemplateLightbox = Object.assign({}, defaultLightbox.api, {
            get: (key) => {
                const lightbox = find(key);

                return lightbox ? lightbox.api : null;
            },
            all: () => instances.map((lightbox) => lightbox.api),
        });
    }

    document.addEventListener('preview:lightbox-open', (event) => {
        const detail = (event && event.detail) || {};
        const target = find(detail.id ?? detail.lightbox ?? detail.target);

        if (!target) {
            return;
        }

        const requestedIndex = Number(detail.index);
        target.open(Number.isFinite(requestedIndex) ? requestedIndex : 0);
    });

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-lightbox-open]');

        if (!trigger) {
            return;
        }

        const raw = trigger.getAttribute('data-lightbox-open');
        const index = raw === null || raw === '' ? 0 : Number.parseInt(raw, 10);
        const target = find(trigger.getAttribute('data-lightbox-target') || '');

        if (!target) {
            return;
        }

        event.preventDefault();
        target.open(Number.isFinite(index) ? index : 0);
    });
}
