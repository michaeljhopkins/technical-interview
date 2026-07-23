<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    Route::get('/secrets', [\App\Http\Controllers\SecretsController::class, 'index'])
        ->name('secrets.index');
    Route::get('secrets/create', [App\Http\Controllers\SecretsController::class, 'create']);
    Route::post('/secrets', [\App\Http\Controllers\SecretsController::class, 'store'])
        ->name('secrets.store');
});

Route::get('/secrets/{uri}', [\App\Http\Controllers\SecretsController::class, 'show'])
    ->middleware([
        \App\Http\Middleware\SecretCanBeViewedMiddleware::class,
        \App\Http\Middleware\DeleteSecret::class,
    ]);
