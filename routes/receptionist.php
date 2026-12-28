<?php
use App\Http\Controllers\Api\V1\Receptionist\AppointmentController;
use App\Http\Controllers\Api\V1\Receptionist\PaymentController;

Route::middleware(['auth:sanctum', 'role:receptionist'])
    ->prefix('receptionist')
    ->group(function () {
        Route::apiResource('appointments', AppointmentController::class)->name('receptionist.appointments.index')
            ->only(['index', 'show']);

        Route::patch(
            'appointments/{appointment}/confirm',
            [AppointmentController::class, 'confirm']
        );

        Route::patch(
            'appointments/{appointment}/reject',
            [AppointmentController::class, 'reject']
        );

        Route::patch(
            'appointments/{appointment}/check-in',
            [AppointmentController::class, 'checkIn']
        );

        Route::patch(
            'appointments/{appointment}/no-show',
            [AppointmentController::class, 'markNoShow']
        );

        Route::apiResource('payments', PaymentController::class)
            ->only(['index', 'show']);

        Route::post(
            'invoices/{invoice}/payments',
            [PaymentController::class, 'store']
        );
});

