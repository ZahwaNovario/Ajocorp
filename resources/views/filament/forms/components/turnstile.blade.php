<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div
        wire:ignore
        x-data="{
            init() {
                let attempts = 0;
                const timer = window.setInterval(() => {
                    attempts++;
                    if (window.turnstile) {
                        window.clearInterval(timer);
                        window.turnstile.render(this.$refs.widget, {
                            sitekey: this.$refs.widget.dataset.sitekey,
                            callback: (token) => this.$wire.set(this.$el.dataset.statePath, token),
                            'expired-callback': () => this.$wire.set(this.$el.dataset.statePath, ''),
                            'error-callback': () => this.$wire.set(this.$el.dataset.statePath, ''),
                        });
                    } else if (attempts > 100) {
                        window.clearInterval(timer);
                    }
                }, 100);
            },
        }"
        data-state-path="{{ $getStatePath() }}"
    >
        <div x-ref="widget" class="min-h-16" data-sitekey="{{ config('services.turnstile.site_key') }}"></div>
    </div>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit" async defer nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}"></script>
</x-dynamic-component>
