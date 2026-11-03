<?php

use App\Http\Controllers\DeskController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/login', [HomeController::class, 'login'])->name('login');

Route::get('/desk', [DeskController::class, 'index'])->name('desk');
Route::get('/desk.php', [DeskController::class, 'index']);
Route::get('/logout', [DeskController::class, 'logout'])->name('logout');
Route::get('/out.php', [DeskController::class, 'logout']);
