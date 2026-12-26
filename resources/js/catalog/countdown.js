let timer = 0;

function pad(value) {
    return String(value).padStart(2, '0');
}

export function initCountdowns() {
    const roots = Array.from(document.querySelectorAll('[data-tmpl-countdown]'))
        .filter((root) => root.dataset.tmplCountdownReady !== '1');

    if (!roots.length) {
        return;
    }

    const items = roots.map((root) => {
        root.dataset.tmplCountdownReady = '1';

        return {
            root,
            target: Date.parse(root.dataset.target || ''),
            expiredMessage: root.dataset.expiredMessage || 'Sudah dimulai',
            blocks: root.querySelector('[data-countdown-display="blocks"]'),
            inline: root.querySelector('[data-countdown-display="inline"]'),
            expired: root.querySelector('[data-countdown-expired]'),
            numbers: {
                days: root.querySelector('[data-countdown="days"]'),
                hours: root.querySelector('[data-countdown="hours"]'),
                minutes: root.querySelector('[data-countdown="minutes"]'),
                seconds: root.querySelector('[data-countdown="seconds"]'),
            },
        };
    });

    const render = (item) => {
        if (!Number.isFinite(item.target)) {
            return;
        }

        const diff = Math.max(0, item.target - Date.now());
        const expired = diff <= 0;

        if (item.expired) {
            item.expired.hidden = !expired;
        }

        if (item.blocks) {
            item.blocks.hidden = expired;
        }

        if (item.inline) {
            item.inline.hidden = expired;
        }

        if (expired) {
            return;
        }

        const parts = {
            days: Math.floor(diff / 86400000),
            hours: Math.floor((diff / 3600000) % 24),
            minutes: Math.floor((diff / 60000) % 60),
            seconds: Math.floor((diff / 1000) % 60),
        };

        for (const key of Object.keys(parts)) {
            const element = item.numbers[key];

            if (element) {
                const text = pad(parts[key]);

                if (element.textContent !== text) {
                    element.textContent = text;
                }
            }
        }

        if (item.inline) {
            const text = `${pad(parts.days)} hari ${pad(parts.hours)}:${pad(parts.minutes)}:${pad(parts.seconds)}`;

            if (item.inline.textContent !== text) {
                item.inline.textContent = text;
            }
        }
    };

    const tick = () => {
        for (const item of items) {
            render(item);
        }
    };

    tick();

    window.clearInterval(timer);
    timer = window.setInterval(tick, 1000);
}
