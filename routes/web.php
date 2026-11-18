<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminFaqController;
use App\Http\Controllers\Admin\AdminPredikatController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AsesorPhotoController;
use App\Http\Controllers\AuthSessionController;
use App\Http\Controllers\CaptchaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EvidenceController;
use App\Http\Controllers\LandingPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingPageController::class)->name('home');
Route::get('/media/asesor/{filename}', AsesorPhotoController::class)->name('media.asesor');
Route::get('/storage/asesor/{filename}', AsesorPhotoController::class);
Route::post('/login', [AuthSessionController::class, 'store'])->name('login')->middleware('throttle:sauran-login');
Route::get('/captcha/refresh', [CaptchaController::class, 'refresh'])->name('captcha.refresh')->middleware('throttle:30,1');

Route::get('/admin', AdminController::class)->name('admin');
Route::get('/admin/dashboard/data', [AdminDashboardController::class, 'data'])
    ->name('admin.dashboard.data')
    ->middleware('throttle:60,1');
Route::get('/admin/rekapitulasi/data', [AdminController::class, 'rekapitulasiData'])
    ->name('admin.rekapitulasi.data')
    ->middleware('throttle:60,1');

Route::middleware('throttle:60,1')->group(function () {
    Route::post('/admin/master-data/bidang', [AdminController::class, 'storeBidang'])
        ->name('admin.master.bidang.store');
    Route::match(['put', 'patch', 'post'], '/admin/master-data/bidang/{id}', [AdminController::class, 'updateBidang'])
        ->name('admin.master.bidang.update');
    Route::match(['delete', 'post'], '/admin/master-data/bidang/{id}/delete', [AdminController::class, 'destroyBidang'])
        ->name('admin.master.bidang.destroy');
    Route::delete('/admin/master-data/bidang/{id}', [AdminController::class, 'destroyBidang']);

    Route::post('/admin/master-data/indikator', [AdminController::class, 'storeIndikator'])
        ->name('admin.master.indikator.store');
    Route::match(['put', 'patch', 'post'], '/admin/master-data/indikator/{id}', [AdminController::class, 'updateIndikator'])
        ->name('admin.master.indikator.update');
    Route::match(['delete', 'post'], '/admin/master-data/indikator/{id}/delete', [AdminController::class, 'destroyIndikator'])
        ->name('admin.master.indikator.destroy');
    Route::delete('/admin/master-data/indikator/{id}', [AdminController::class, 'destroyIndikator']);

    Route::post('/admin/master-data/penugasan-asesor', [AdminController::class, 'storePenugasanAsesor'])
        ->name('admin.master.penugasan.store');
    Route::match(['put', 'patch', 'post'], '/admin/master-data/penugasan-asesor/{id}', [AdminController::class, 'updatePenugasanAsesor'])
        ->name('admin.master.penugasan.update');
    Route::match(['delete', 'post'], '/admin/master-data/penugasan-asesor/{id}/delete', [AdminController::class, 'destroyPenugasanAsesor'])
        ->name('admin.master.penugasan.destroy');
    Route::delete('/admin/master-data/penugasan-asesor/{id}', [AdminController::class, 'destroyPenugasanAsesor']);

    Route::post('/admin/master-data/komisi-asesor', [AdminController::class, 'storeKomisiAsesor'])
        ->name('admin.master.komisi.store');
    Route::match(['put', 'patch', 'post'], '/admin/master-data/komisi-asesor/{id}', [AdminController::class, 'updateKomisiAsesor'])
        ->name('admin.master.komisi.update');
    Route::match(['delete', 'post'], '/admin/master-data/komisi-asesor/{id}/delete', [AdminController::class, 'destroyKomisiAsesor'])
        ->name('admin.master.komisi.destroy');
    Route::delete('/admin/master-data/komisi-asesor/{id}', [AdminController::class, 'destroyKomisiAsesor']);

    Route::post('/admin/master-data/config', [AdminController::class, 'storeConfig'])
        ->name('admin.master.config.store');
    Route::match(['put', 'patch', 'post'], '/admin/master-data/config/{id}', [AdminController::class, 'updateConfig'])
        ->name('admin.master.config.update');
    Route::match(['delete', 'post'], '/admin/master-data/config/{id}/delete', [AdminController::class, 'destroyConfig'])
        ->name('admin.master.config.destroy');
    Route::delete('/admin/master-data/config/{id}', [AdminController::class, 'destroyConfig']);

    Route::post('/admin/master-data/faq', [AdminFaqController::class, 'store'])
        ->name('admin.master.faq.store');
    Route::match(['put', 'patch', 'post'], '/admin/master-data/faq/{id}', [AdminFaqController::class, 'update'])
        ->name('admin.master.faq.update');
    Route::match(['delete', 'post'], '/admin/master-data/faq/{id}/delete', [AdminFaqController::class, 'destroy'])
        ->name('admin.master.faq.destroy');
    Route::delete('/admin/master-data/faq/{id}', [AdminFaqController::class, 'destroy']);

    Route::post('/admin/master-data/predikat', [AdminPredikatController::class, 'store'])
        ->name('admin.master.predikat.store');
    Route::match(['put', 'patch', 'post'], '/admin/master-data/predikat/{id}', [AdminPredikatController::class, 'update'])
        ->name('admin.master.predikat.update');
    Route::match(['delete', 'post'], '/admin/master-data/predikat/{id}/delete', [AdminPredikatController::class, 'destroy'])
        ->name('admin.master.predikat.destroy');
    Route::delete('/admin/master-data/predikat/{id}', [AdminPredikatController::class, 'destroy']);

    Route::post('/admin/master-data/users', [AdminUserController::class, 'store'])
        ->name('admin.master.users.store');
    Route::match(['put', 'patch', 'post'], '/admin/master-data/users/{id}', [AdminUserController::class, 'update'])
        ->name('admin.master.users.update');
    Route::match(['delete', 'post'], '/admin/master-data/users/{id}/delete', [AdminUserController::class, 'destroy'])
        ->name('admin.master.users.destroy');
    Route::delete('/admin/master-data/users/{id}', [AdminUserController::class, 'destroy']);
});

Route::get('/admin/{tab}', AdminController::class)
    ->whereIn('tab', ['dashboard', 'input_eviden', 'verifikasi', 'master_data', 'rekapitulasi'])
    ->name('admin.tab');

Route::middleware('sauran.auth')->group(function () {
    Route::get('/desk', DashboardController::class)->name('desk');
    Route::get('/desk.php', DashboardController::class);
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::post('/desk/eviden', [EvidenceController::class, 'store'])->name('desk.eviden')->middleware('throttle:60,1');
    Route::post('/dashboard/eviden', [EvidenceController::class, 'store'])->name('dashboard.eviden')->middleware('throttle:60,1');
    Route::post('/logout', [AuthSessionController::class, 'destroy'])->name('logout');
});

Route::get('/out.php', fn () => redirect()->route('home'));
