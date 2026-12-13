<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KamarController;
use Illuminate\Support\Facades\Route;


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('kamar.index'));
    Route::resource('kamar', KamarController::class);
});

Route::get('/api/kamar', function () {
    return \App\Models\Kamar::all();
});