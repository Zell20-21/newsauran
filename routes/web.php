<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthSessionController;
use App\Http\Controllers\CaptchaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EvidenceController;
use App\Http\Controllers\LandingPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingPageController::class)->name('home');
Route::post('/login', [AuthSessionController::class, 'store'])->name('login')->middleware('throttle:10,1');
Route::get('/captcha/refresh', [CaptchaController::class, 'refresh'])->name('captcha.refresh')->middleware('throttle:30,1');

Route::get('/admin', AdminController::class)->name('admin');
Route::get('/admin/rekapitulasi/data', [AdminController::class, 'rekapitulasiData'])
    ->name('admin.rekapitulasi.data')
    ->middleware('throttle:60,1');
Route::get('/admin/{tab}', AdminController::class)
    ->whereIn('tab', ['dashboard', 'input_eviden', 'verifikasi', 'master_data', 'rekapitulasi'])
    ->name('admin.tab');

Route::middleware('sauran.auth')->group(function () {
    Route::get('/desk', DashboardController::class)->name('desk');
    Route::get('/desk.php', DashboardController::class);
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::post('/desk/eviden', [EvidenceController::class, 'store'])->name('desk.eviden');
    Route::post('/dashboard/eviden', [EvidenceController::class, 'store'])->name('dashboard.eviden');
    Route::post('/logout', [AuthSessionController::class, 'destroy'])->name('logout');
});

Route::get('/out.php', fn () => redirect()->route('home'));
