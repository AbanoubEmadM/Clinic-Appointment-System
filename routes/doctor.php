<?php
use App\Http\Controllers\Api\V1\Doctor\AppointmentController;
use App\Http\Controllers\Api\V1\Doctor\VisitController;
use App\Http\Controllers\Api\V1\Doctor\ReviewController;

Route::middleware(['auth:sanctum', 'role:doctor'])
    ->prefix('doctor')
    ->as('doctor.')
    ->group(function () {
        Route::apiResource('appointments', AppointmentController::class);

        Route::apiResource('visits', VisitController::class)->except(['destroy']);
        Route::get('reviews', [ReviewController::class, 'index'])->name('reviews.index');
        Route::post('appointments/{appointment}/visits', [VisitController::class, 'store'])
            ->name('appointments.visits.store');
    });
