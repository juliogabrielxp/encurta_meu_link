<?php

use App\Http\Controllers\UrlController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\RateLimiter;

Route::get('/', [UrlController::class, 'index'])->name('home');
Route::post('/shorten', [UrlController::class, 'store'])->name('store')->middleware('throttle:10,1');
Route::get('/{code}', [UrlController::class, 'redirect'])->name('redirect');
