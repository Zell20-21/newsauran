<?php

use App\Http\Controllers\DeskController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/login', [HomeController::class, 'login'])->name('login')->middleware('throttle:10,1');

Route::middleware('sauran.auth')->group(function () {
    Route::get('/desk', [DeskController::class, 'index'])->name('desk');
    Route::get('/desk.php', [DeskController::class, 'index']);
    Route::get('/dashboard', [DeskController::class, 'index'])->name('dashboard');
    Route::post('/desk/eviden', [DeskController::class, 'storeEviden'])->name('desk.eviden');
    Route::post('/dashboard/eviden', [DeskController::class, 'storeEviden'])->name('dashboard.eviden');
});

Route::get('/logout', [DeskController::class, 'logout'])->name('logout');
Route::get('/out.php', [DeskController::class, 'logout']);
