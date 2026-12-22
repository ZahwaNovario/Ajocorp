<?php

use App\Http\Controllers\AuthFlowController;
use Illuminate\Support\Facades\Route;

Route::get('/auth/magic/{user}', [AuthFlowController::class, 'magic'])->name('magic.login')->middleware('throttle:10,1');
Route::middleware('auth')->group(function () {
    Route::get('/auth/qr', [AuthFlowController::class, 'qrShow'])->name('qr.approve');
    Route::post('/auth/qr', [AuthFlowController::class, 'qrApprove'])->name('qr.confirm');
});
// Middleware "auth" butuh route bernama "login". Hapus baris ini jika sudah ada.
Route::get('/login', fn () => redirect()->route('filament.admin.auth.login'))->name('login');
