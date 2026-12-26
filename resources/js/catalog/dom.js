export function dispatch(name, detail = {}) {
    return document.dispatchEvent(new CustomEvent(name, {
        detail,
        bubbles: true,
        cancelable: true,
    }));
}

export function prefersReducedMotion() {
    return typeof window.matchMedia === 'function'
        && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

let scrollLockCount = 0;
let previousBodyOverflow = '';
let previousHtmlOverflow = '';

export function lockScroll() {
    if (scrollLockCount === 0) {
        previousBodyOverflow = document.body.style.overflow;
        previousHtmlOverflow = document.documentElement.style.overflow;
        document.body.style.overflow = 'hidden';
        document.documentElement.style.overflow = 'hidden';
    }

    scrollLockCount += 1;
}

export function unlockScroll() {
    if (scrollLockCount === 0) {
        return;
    }

    scrollLockCount -= 1;

    if (scrollLockCount === 0) {
        document.body.style.overflow = previousBodyOverflow;
        document.documentElement.style.overflow = previousHtmlOverflow;
    }
}

export function focusWithoutScroll(element) {
    if (!element || typeof element.focus !== 'function') {
        return;
    }

    try {
        element.focus({ preventScroll: true });
    } catch {
        element.focus();
    }
}

export function getFocusable(container) {
    if (!container) {
        return [];
    }

    const selector = 'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

    return Array.from(container.querySelectorAll(selector)).filter((element) => {
        if (element.hidden || element.closest('[hidden]')) {
            return false;
        }

        return element.getClientRects().length > 0;
    });
}
