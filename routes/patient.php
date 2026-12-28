<?php
use App\Http\Controllers\Api\V1\Patient\AppointmentController;
use App\Http\Controllers\Api\V1\Patient\VisitController;
use App\Http\Controllers\Api\V1\Patient\ReviewController;
use App\Http\Controllers\Api\V1\Patient\InvoiceController;

Route::middleware(['auth:sanctum', 'role:patient'])
    ->prefix('patient')
    ->group(function () {
Route::apiResource('appointments', AppointmentController::class)
    ->names('patient.appointments');
    Route::apiResource('visits', VisitController::class)->names('doctor.visits');
    Route::apiResource('payments', InvoiceController::class);
    Route::apiResource('reviews', ReviewController::class);

});
