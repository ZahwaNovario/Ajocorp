import { dispatch, focusWithoutScroll, prefersReducedMotion } from './dom.js';

const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const PHONE_PATTERN = /^[\d+\-\s()]{6,}$/;

function validateField(field, value) {
    if (field.required && !value.trim()) {
        return 'Wajib diisi.';
    }

    if (field.type === 'email' && value) {
        if (!EMAIL_PATTERN.test(value)) {
            return 'Format email tidak valid.';
        }
    }

    if (field.type === 'tel' && value) {
        if (!PHONE_PATTERN.test(value)) {
            return 'Nomor telepon tidak valid.';
        }
    }

    if (field.type === 'date' && value) {
        const parsed = new Date(value);

        if (Number.isNaN(parsed.getTime())) {
            return 'Tanggal tidak valid.';
        }
    }

    return null;
}

function initForm(form) {
    const fieldWraps = Array.from(form.querySelectorAll('[data-tmpl-form-field]'));
    const submitButton = form.querySelector('[data-tmpl-form-submit]');
    const resetButton = form.querySelector('[data-tmpl-form-reset]');
    const statusElement = form.querySelector('[data-tmpl-form-status]');
    const submitLabel = submitButton ? submitButton.querySelector('[data-tmpl-form-submit-label]') : null;

    let submitted = false;
    let submitting = false;
    let statusTimer = 0;

    const getInput = (wrap) => wrap.querySelector('[data-tmpl-form-input]');

    const readConfig = (wrap) => ({
        key: wrap.dataset.fieldKey || '',
        label: wrap.dataset.fieldLabel || '',
        type: wrap.dataset.fieldType || 'text',
        required: wrap.dataset.fieldRequired === '1',
    });

    const readValue = (wrap) => {
        const input = getInput(wrap);

        return input ? input.value : '';
    };

    const setError = (wrap, message) => {
        const input = getInput(wrap);
        const errorElement = wrap.querySelector('.tmpl-form__error');

        wrap.dataset.tmplFormError = message ? 'true' : 'false';

        if (input) {
            input.setAttribute('aria-invalid', message ? 'true' : 'false');
        }

        if (errorElement) {
            errorElement.textContent = message || '';
            errorElement.hidden = !message;
        }
    };

    const validateWrap = (wrap) => {
        const message = validateField(readConfig(wrap), readValue(wrap));
        setError(wrap, message);

        return !message;
    };

    const readValues = () => {
        const values = {};

        for (const wrap of fieldWraps) {
            values[wrap.dataset.fieldKey || ''] = readValue(wrap);
        }

        return values;
    };

    const setSubmitting = (busy) => {
        submitting = busy;

        if (!submitButton) {
            return;
        }

        submitButton.disabled = busy;

        if (submitLabel) {
            submitLabel.textContent = busy
                ? (submitButton.dataset.busyLabel || 'Mengirim…')
                : (submitButton.dataset.idleLabel || 'Kirim');
        }
    };

    const setStatus = (text) => {
        if (!statusElement) {
            return;
        }

        window.clearTimeout(statusTimer);
        statusElement.textContent = text;

        if (text) {
            statusTimer = window.setTimeout(() => {
                statusElement.textContent = '';
            }, 4000);
        }
    };

    for (const wrap of fieldWraps) {
        const input = getInput(wrap);

        if (!input) {
            continue;
        }

        input.addEventListener('blur', () => {
            if (submitted) {
                validateWrap(wrap);
            }
        });

        input.addEventListener('input', () => {
            if (wrap.dataset.tmplFormError === 'true') {
                validateWrap(wrap);
            }
        });
    }

    form.addEventListener('submit', (event) => {
        event.preventDefault();

        if (submitting) {
            return;
        }

        submitted = true;

        let firstInvalid = null;

        for (const wrap of fieldWraps) {
            if (!validateWrap(wrap) && !firstInvalid) {
                firstInvalid = wrap;
            }
        }

        if (firstInvalid) {
            const scrollTarget = form.querySelector('[data-tmpl-form-error="true"]') || firstInvalid;
            scrollTarget.scrollIntoView({
                behavior: prefersReducedMotion() ? 'auto' : 'smooth',
                block: 'center',
            });

            const firstInput = getInput(scrollTarget);
            if (firstInput) {
                focusWithoutScroll(firstInput);
            }

            return;
        }

        setSubmitting(true);

        const values = readValues();
        const fields = fieldWraps.map(readConfig);
        const proceed = dispatch('preview:form-submit', { form, values, fields });

        const lines = [];
        const overrideMessage = form.dataset.whatsappMessage || '';
        lines.push(overrideMessage !== '' ? overrideMessage : (form.dataset.whatsappPrefix || ''));

        if (fields.some((field) => values[field.key])) {
            lines.push('');

            for (const field of fields) {
                if (values[field.key]) {
                    lines.push(`${field.label}: ${values[field.key]}`);
                }
            }
        }

        const message = lines.join('\n');
        const phone = (form.dataset.whatsappPhone || '6285188627365').replace(/\D+/g, '');
        const url = `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;

        window.setTimeout(() => {
            if (proceed !== false) {
                window.open(url, '_blank', 'noopener,noreferrer');
            }

            setSubmitting(false);
            submitted = false;
            setStatus('Pesan WhatsApp dibuka di tab baru.');
            dispatch('preview:form-success', { form, values });
        }, 600);
    });

    if (resetButton) {
        resetButton.addEventListener('click', () => {
            for (const wrap of fieldWraps) {
                const input = getInput(wrap);

                if (input) {
                    input.value = '';
                }

                setError(wrap, null);
            }

            submitted = false;
            setStatus('');
            dispatch('preview:form-reset', { form });
        });
    }
}

export function initForms() {
    const forms = document.querySelectorAll('[data-tmpl-form]');

    for (const form of forms) {
        if (form.dataset.tmplFormReady === '1') {
            continue;
        }
        form.dataset.tmplFormReady = '1';

        initForm(form);
    }
}
