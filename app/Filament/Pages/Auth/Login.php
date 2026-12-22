<?php

namespace App\Filament\Pages\Auth;

use App\Models\User;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;

class Login extends BaseLogin
{
    protected string $view = 'filament.pages.auth.login';

    public string $identity = '';
    public string $password = '';
    public string $sent = '';
    public string $qrToken = '';

    public function mount(): void
    {
        parent::mount();
        $this->refreshQr();
    }

    public function refreshQr(): void
    {
        $this->qrToken = Str::random(40);
        Cache::put('qr:'.$this->qrToken, [
            'status' => 'pending',
            'ua' => Str::limit((string) request()->userAgent(), 70),
            'ip' => request()->ip(),
        ], 120);
    }

    #[Computed]
    public function qrSvg(): HtmlString
    {
        $svg = (new Writer(new ImageRenderer(new RendererStyle(172, 0), new SvgImageBackEnd())))
            ->writeString(route('qr.approve', ['t' => $this->qrToken]));

        return new HtmlString(Str::after($svg, '?>'));
    }

    public function checkQr(): void
    {
        $d = Cache::get('qr:'.$this->qrToken);
        if (! $d) { $this->refreshQr(); return; }
        if (($d['status'] ?? '') !== 'approved') return;

        Cache::forget('qr:'.$this->qrToken);
        Filament::auth()->loginUsingId($d['user'], true);
        session()->regenerate();
        $this->redirect(Filament::getUrl());
    }

    protected function cleanIdentity(): string
    {
        return $this->identity = Str::limit(preg_replace('/[\x00-\x1f\x7f<>\s]/u', '', (string) $this->identity), 254, '');
    }

    protected function throttle(): void
    {
        $key = 'login:'.request()->ip().'|'.Str::lower($this->identity);
        if (RateLimiter::tooManyAttempts($key, 6)) {
            throw ValidationException::withMessages(['identity' => 'Too many attempts. Try again in a minute.']);
        }
        RateLimiter::hit($key, 60);
    }

    protected function field(): string
    {
        return filter_var($this->identity, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
    }

    public function authenticate(): ?LoginResponse
    {
        $this->cleanIdentity();
        if ($this->identity === '') throw ValidationException::withMessages(['identity' => 'Enter your email or username.']);
        if ($this->field() === 'username' && ! preg_match('/^[a-z0-9._-]{3,32}$/i', $this->identity)) {
            throw ValidationException::withMessages(['identity' => 'Enter a valid email or username.']);
        }
        if ($this->password === '' || strlen($this->password) > 200) throw ValidationException::withMessages(['password' => 'Enter your password.']);

        $this->throttle();

        if (! Filament::auth()->attempt([$this->field() => $this->identity, 'password' => $this->password], true)) {
            throw ValidationException::withMessages(['identity' => 'Email, username or password is wrong.']);
        }
        session()->regenerate();

        return app(LoginResponse::class);
    }

    public function sendMagicLink(): void
    {
        $this->cleanIdentity();
        if (! filter_var($this->identity, FILTER_VALIDATE_EMAIL)) {
            throw ValidationException::withMessages(['identity' => $this->identity === '' ? 'Enter your email or username.' : 'Enter your email address to get a link.']);
        }
        $this->throttle();

        if ($user = User::where('email', $this->identity)->first()) {
            $nonce = Str::random(32);
            Cache::put("magic:$nonce", $user->id, 600);
            $url = URL::temporarySignedRoute('magic.login', now()->addMinutes(10), ['user' => $user->id, 'n' => $nonce]);
            Mail::raw("Sign in to Ajocorp (valid for 10 minutes, one use):\n\n$url", fn ($m) => $m->to($user->email)->subject('Your sign-in link'));
        }
        $this->sent = $this->identity; // jawaban sama baik akun ada maupun tidak
    }

    public function backToForm(): void
    {
        $this->sent = '';
    }
}
