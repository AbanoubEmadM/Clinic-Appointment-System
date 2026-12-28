<?php
use App\Http\Controllers\Api\V1\Auth\RegisterController;
use App\Http\Controllers\Api\V1\Auth\LoginController;
use App\Http\Controllers\Api\V1\Auth\LogoutController;

Route::prefix('auth')->group(function () {
    Route::post('register', RegisterController::class)->name('auth.register');
    Route::post('login', LoginController::class)
        ->middleware(['throttle:5,1'])
        ->name('auth.login');
    Route::post('logout', LogoutController::class)
        ->middleware(['auth:sanctum'])
        ->name('auth.logout');
});
