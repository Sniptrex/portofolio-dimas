<?php

use App\Http\Controllers\CekLinkController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', PortfolioController::class)->name('home');

// Tanpa middleware web: cookie sesi membuat jawabannya tidak bisa disimpan CDN.
Route::get('/cek-link/{proyek}', CekLinkController::class)->whereNumber('proyek')->withoutMiddleware('web')->name('cek-link');
