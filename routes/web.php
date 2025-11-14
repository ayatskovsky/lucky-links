<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LuckyLinkController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'show'])->name('home');
Route::post('/register', [HomeController::class, 'register'])->name('register.submit');

Route::prefix('link/{luckyLink}')
    ->name('link.')
    ->middleware('check-lucky-link')
    ->group(function () {
        Route::get('/', [LuckyLinkController::class, 'show'])->name('show');
        Route::post('/generate', [LuckyLinkController::class, 'generate'])->name('generate');
        Route::post('/deactivate', [LuckyLinkController::class, 'deactivate'])->name('deactivate');
        Route::post('/feeling-lucky', [LuckyLinkController::class, 'feelingLucky'])->name('feeling-lucky');
        Route::get('/history', [LuckyLinkController::class, 'history'])->name('history');
    });
