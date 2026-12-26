export function initAudioToggles() {
    const roots = document.querySelectorAll('[data-tmpl-audio]');

    for (const root of roots) {
        if (root.dataset.tmplAudioReady === '1') {
            continue;
        }
        root.dataset.tmplAudioReady = '1';

        const audio = root.querySelector('[data-audio-element]');
        const button = root.querySelector('[data-audio-toggle]');
        const bars = root.querySelector('[data-audio-bars]');
        const iconOff = root.querySelector('[data-audio-icon-off]');
        const label = root.querySelector('[data-audio-label]');
        const parsedVolume = Number(root.dataset.volume || 0.4);
        const volume = Number.isFinite(parsedVolume) ? Math.max(0, Math.min(1, parsedVolume)) : 0.4;
        const storageKey = root.dataset.storageKey || 'tmpl-audio';

        if (!audio || !button) {
            continue;
        }

        let playing = false;

        const render = () => {
            button.classList.toggle('tmpl-audio__btn--on', playing);
            button.setAttribute('aria-pressed', playing ? 'true' : 'false');
            button.setAttribute('aria-label', playing ? 'Matikan musik' : 'Putar musik');

            if (bars) {
                bars.hidden = !playing;
            }
            if (iconOff) {
                iconOff.hidden = playing;
            }
            if (label) {
                label.textContent = playing ? 'Musik on' : 'Musik';
            }
        };

        const persist = (value) => {
            try {
                window.localStorage.setItem(storageKey, value);
            } catch {
                /* Preference storage is optional. */
            }
        };

        const startPlayback = () => {
            audio.volume = volume;

            let attempt = null;

            try {
                attempt = audio.play();
            } catch (error) {
                console.warn('[catalog-preview] audio play failed:', error);
                root.dataset.audioError = 'true';
                render();
                return;
            }

            if (attempt && typeof attempt.then === 'function') {
                attempt.then(() => {
                    playing = true;
                    render();
                    persist('1');
                }).catch((error) => {
                    console.warn('[catalog-preview] audio play failed:', error);
                    playing = false;
                    render();
                });
            } else {
                playing = true;
                render();
                persist('1');
            }
        };

        const stopPlayback = () => {
            audio.pause();
            playing = false;
            render();
            persist('0');
        };

        audio.volume = volume;

        audio.addEventListener('error', () => {
            root.dataset.audioError = 'true';
        });

        audio.addEventListener('pause', () => {
            if (playing) {
                playing = false;
                render();
            }
        });

        audio.addEventListener('play', () => {
            if (!playing) {
                playing = true;
                render();
            }
        });

        button.addEventListener('click', () => {
            if (playing) {
                stopPlayback();
            } else {
                startPlayback();
            }
        });

        render();

        try {
            if (window.localStorage.getItem(storageKey) === '1') {
                startPlayback();
            }
        } catch {
            /* Preference storage is optional. */
        }
    }
}
