<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\StudioController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/services', [StudioController::class, 'services'])->name('services.index');
Route::get('/process', [StudioController::class, 'process'])->name('process.index');
Route::get('/studio', [StudioController::class, 'studio'])->name('studio.index');

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project:slug}', [ProjectController::class, 'show'])
    ->where('project', '[A-Za-z0-9_-]+')
    ->name('projects.show');

Route::get('/inquiries', [InquiryController::class, 'create'])->name('inquiries.create');
Route::post('/inquiries', [InquiryController::class, 'store'])
    ->middleware('throttle:inquiries')
    ->name('inquiries.store');

require __DIR__.'/ajocorp.php';
