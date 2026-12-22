<?php

namespace App\Http\Controllers;

use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class AuthFlowController extends Controller
{
    public function magic(Request $r, User $user)
    {
        abort_unless($r->hasValidSignature(), 403, 'Link expired or invalid.');
        abort_unless(Cache::pull('magic:'.$r->query('n')) === $user->id, 403, 'Link already used.');
        Auth::login($user, true);
        $r->session()->regenerate();

        return redirect(Filament::getUrl());
    }

    public function qrShow(Request $r)
    {
        $d = Cache::get('qr:'.$r->query('t'));
        abort_unless($d, 404, 'QR expired. Reload the sign-in page.');

        return view('qr-approve', ['t' => $r->query('t'), 'req' => $d]);
    }

    public function qrApprove(Request $r)
    {
        $t = (string) $r->input('t');
        $d = Cache::get("qr:$t");
        abort_unless($d, 404);
        // array union would keep the existing 'status' => 'pending' key.
        $d['status'] = 'approved';
        $d['user'] = $r->user()->id;
        Cache::put("qr:$t", $d, 120);

        return view('qr-approve', ['t' => $t, 'req' => $d, 'done' => true]);
    }
}
