<div class="ajo-login" wire:poll.5s="checkQr">
    <div class="lw">
        <div class="lt rise">
            <div class="hp"><span class="lg">A</span>Ajocorp</div>
            @include('filament.hooks.theme-seg', ['inline' => true])
        </div>

        <div class="lc card fx rise" style="--i:1">
            <section class="lf">
                <h1 class="rise" style="--i:2">Start with login</h1>

                @if ($sent)
                    <div class="sent pop">
                        <b>Check your email</b>
                        <p class="mut sm">If <b>{{ $sent }}</b> has an account, a link is on its way. It expires in 10 minutes.</p>
                        <button type="button" class="lnk sm" wire:click="backToForm">Use another email</button>
                    </div>
                @else
                    <form class="ff" wire:submit="authenticate" novalidate>
                        <input class="fld rise" style="--i:3" wire:model="identity" placeholder="Email or username" autocomplete="username" maxlength="254" autocapitalize="none" spellcheck="false" aria-label="Email or username" autofocus>
                        @error('identity') <p class="err" role="alert">{{ $message }}</p> @enderror
                        <input class="fld rise" style="--i:4" type="password" wire:model="password" placeholder="Password" autocomplete="current-password" maxlength="200" aria-label="Password">
                        @error('password') <p class="err" role="alert">{{ $message }}</p> @enderror
                        <button class="btn hot mag rise" style="--i:5" type="submit" data-ajo-dive>
                            <span wire:loading.remove wire:target="authenticate">Sign in</span><span wire:loading wire:target="authenticate" class="spin"></span>
                        </button>
                        <div class="orl rise" style="--i:6"><span>or</span></div>
                        <button class="btn mag rise" style="--i:7" type="button" wire:click="sendMagicLink">
                            <span wire:loading.remove wire:target="sendMagicLink">Sign in with link</span><span wire:loading wire:target="sendMagicLink" class="spin"></span>
                        </button>
                    </form>
                @endif
            </section>

            <aside class="lq rise" style="--i:3">
                <div class="qb">{!! $this->qrSvg !!}<i class="qs"></i></div>
                <h2>Sign in with QR</h2>
                <button type="button" class="lnk sm" wire:click="refreshQr">Refresh code</button>
            </aside>
        </div>
    </div>
</div>
