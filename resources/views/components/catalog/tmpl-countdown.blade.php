@props([
    'target',
    'variant' => 'blocks',
    'label' => 'Hitung mundur',
    'expiredMessage' => 'Sudah dimulai',
    'accent' => 'var(--tmpl-accent)',
])

@php
    $variant = $variant === 'inline' ? 'inline' : 'blocks';
    $targetString = $target instanceof \DateTimeInterface
        ? $target->format(\DateTimeInterface::ATOM)
        : (string) $target;

    $diffSeconds = null;
    try {
        $targetTime = \Illuminate\Support\Carbon::parse($targetString);
        $diffSeconds = max(0, $targetTime->getTimestamp() - now()->getTimestamp());
    } catch (\Throwable) {
        $diffSeconds = null;
    }

    $expired = $diffSeconds === 0;
    $days = $diffSeconds === null ? 0 : intdiv($diffSeconds, 86400);
    $hours = $diffSeconds === null ? 0 : intdiv($diffSeconds % 86400, 3600);
    $minutes = $diffSeconds === null ? 0 : intdiv($diffSeconds % 3600, 60);
    $seconds = $diffSeconds === null ? 0 : $diffSeconds % 60;

    $pad = static fn (int $number): string => str_pad((string) $number, 2, '0', STR_PAD_LEFT);
    $inlineText = $pad($days).' hari '.$pad($hours).':'.$pad($minutes).':'.$pad($seconds);
@endphp

<div
    {{ $attributes->class(['tmpl-countdown', 'tmpl-countdown--'.$variant])->merge(['style' => '--accent: '.$accent.';']) }}
    data-tmpl-countdown
    data-target="{{ $targetString }}"
    data-expired-message="{{ $expiredMessage }}"
    role="timer"
    aria-live="off"
>
    @if (filled($label))
        <p class="tmpl-countdown__label">{{ $label }}</p>
    @endif

    @if ($variant === 'blocks')
        <div class="tmpl-countdown__blocks" data-countdown-display="blocks" @if ($expired) hidden @endif>
            <div class="tmpl-countdown__block">
                <span class="tmpl-countdown__num" data-countdown="days">{{ $pad($days) }}</span>
                <span class="tmpl-countdown__unit">hari</span>
            </div>
            <span class="tmpl-countdown__sep" aria-hidden="true">:</span>
            <div class="tmpl-countdown__block">
                <span class="tmpl-countdown__num" data-countdown="hours">{{ $pad($hours) }}</span>
                <span class="tmpl-countdown__unit">jam</span>
            </div>
            <span class="tmpl-countdown__sep" aria-hidden="true">:</span>
            <div class="tmpl-countdown__block">
                <span class="tmpl-countdown__num" data-countdown="minutes">{{ $pad($minutes) }}</span>
                <span class="tmpl-countdown__unit">menit</span>
            </div>
            <span class="tmpl-countdown__sep" aria-hidden="true">:</span>
            <div class="tmpl-countdown__block">
                <span class="tmpl-countdown__num" data-countdown="seconds">{{ $pad($seconds) }}</span>
                <span class="tmpl-countdown__unit">detik</span>
            </div>
        </div>
    @else
        <p class="tmpl-countdown__inline" data-countdown-display="inline" @if ($expired) hidden @endif>{{ $inlineText }}</p>
    @endif

    <p class="tmpl-countdown__expired" data-countdown-expired @if (! $expired) hidden @endif>{{ $expiredMessage }}</p>
</div>
