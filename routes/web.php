<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HalamanController;

Route::get('/', function () {
    return view('login');
});
Route::post('/login', [HalamanController::class, 'loginSubmit'])->name('loginSubmit');
Route::get('/dashboard', [HalamanController::class, 'dashboard'])->name('dashboard');
Route::get('/pengelolaan', [HalamanController::class, 'pengelolaan'])->name('pengelolaan');
Route::get('/profile', [HalamanController::class, 'profile'])->name('profile');
