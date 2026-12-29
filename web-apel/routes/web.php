<?php

use App\Http\Controllers\ApelController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ApelController::class, 'home'])->name('home');
Route::get('/funfact', [ApelController::class, 'funfact'])->name('funfact');
Route::get('/deteksi', [ApelController::class, 'index'])->name('deteksi');
Route::post('/detect', [ApelController::class, 'detect'])->name('detect');
