@php($t = (string) $getState())
<div class="ajo-pc">
    <span class="ajo-avc" style="--h: {{ 186 + (crc32($t) % 34) }}">{{ mb_strtoupper(mb_substr($t ?: '?', 0, 1)) }}</span>
    <div>
        <b>{{ $t }}</b>
        @if ($sub = $getSub())<small>{{ $sub }}</small>@endif
    </div>
</div>
