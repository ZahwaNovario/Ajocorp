@if (($turnstile['enabled'] ?? false) && filled($turnstile['site_key'] ?? null))
    @php($turnstileFieldId = $turnstileFieldId ?? 'turnstile_token')
    <div>
        <p class="mb-2 text-sm font-medium text-slate-200">Security check</p>
        <input type="hidden" id="{{ $turnstileFieldId }}" name="turnstile_token" value="{{ old('turnstile_token') }}">
        <div
            class="min-h-16"
            data-turnstile-widget
            data-sitekey="{{ $turnstile['site_key'] }}"
            data-target="{{ $turnstileFieldId }}"
        ></div>
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit" async defer nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}"></script>
        <script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">
            (function () {
                var target = document.getElementById(@js($turnstileFieldId));
                var container = document.querySelector('[data-turnstile-widget][data-target="' + @js($turnstileFieldId) + '"]');

                if (!target || !container) {
                    return;
                }

                var attempts = 0;
                var timer = window.setInterval(function () {
                    attempts++;

                    if (window.turnstile) {
                        window.clearInterval(timer);
                        window.turnstile.render(container, {
                            sitekey: container.dataset.sitekey,
                            callback: function (token) {
                                target.value = token;
                            },
                            'expired-callback': function () {
                                target.value = '';
                            },
                            'error-callback': function () {
                                target.value = '';
                            },
                        });
                    } else if (attempts > 100) {
                        window.clearInterval(timer);
                    }
                }, 100);
            })();
        </script>
    </div>
@endif
