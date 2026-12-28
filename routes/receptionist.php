<?php
use App\Http\Controllers\Api\V1\Receptionist\AppointmentController;
use App\Http\Controllers\Api\V1\Receptionist\PaymentController;

Route::middleware(['auth:sanctum', 'role:receptionist'])
    ->prefix('receptionist')
    ->as('receptionist.')
    ->group(function () {
        Route::apiResource('appointments', AppointmentController::class);

        Route::patch(
            'appointments/{appointment}/confirm',
            [AppointmentController::class, 'confirm']
        )->name('appointments.confirm');

        Route::patch(
            'appointments/{appointment}/reject',
            [AppointmentController::class, 'reject']
        )->name('appointments.reject');

        Route::patch(
            'appointments/{appointment}/check-in',
            [AppointmentController::class, 'checkIn']
        )->name('appointments.check-in');

        Route::patch(
            'appointments/{appointment}/no-show',
            [AppointmentController::class, 'markNoShow']
        )->name('appointments.no-show');

        Route::apiResource('payments', PaymentController::class)
            ->only(['index', 'show']);

        Route::post(
            'invoices/{invoice}/payments',
            [PaymentController::class, 'store']
        )->name('invoices.payments.store');
    });

