<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Approve sign-in</title>
<style>body{font:16px system-ui;background:#e8e6df;display:grid;place-items:center;min-height:100vh;margin:0}.c{background:#fff;border-radius:24px;padding:28px;max-width:340px;box-shadow:0 20px 50px -20px #0003}button{width:100%;padding:14px;border:0;border-radius:99px;background:#0e5565;color:#fff;font-weight:600;margin-top:16px}small{color:#777}</style></head><body><div class="c">
@if(!empty($done))<h2>Device approved</h2><p>You can go back to the sign-in screen.</p>
@else<h2>Sign in on another device?</h2><p>Approve only if you opened that sign-in page yourself.</p><small>{{ $req['ua'] }} · {{ $req['ip'] }}</small>
<form method="POST" action="{{ route('qr.confirm') }}">@csrf<input type="hidden" name="t" value="{{ $t }}"><button>Approve</button></form>@endif
</div></body></html>
