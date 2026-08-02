<?php

namespace App\OpenApi\Requests;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'UpdateAppointmentRequest',
    required: ['doctor_id', 'patient_id', 'status', 'duration_time', 'scheduled_at', 'chief_complaint'],
    description: 'AppointmentRequest validation rules (patient update)',
    properties: [
        new OA\Property(property: 'doctor_id', type: 'integer', example: 1),
        new OA\Property(property: 'patient_id', type: 'integer', example: 5),
        new OA\Property(
            property: 'status',
            type: 'string',
            maxLength: 20,
            enum: [
                'pending_confirmation',
                'scheduled',
                'checked_in',
                'completed',
                'cancelled',
                'no_show',
            ],
            example: 'scheduled'
        ),
        new OA\Property(property: 'duration_time', type: 'integer', example: 30),
        new OA\Property(property: 'scheduled_at', type: 'string', format: 'date-time', example: '2026-06-25T10:00:00Z'),
        new OA\Property(property: 'chief_complaint', type: 'string', maxLength: 255, example: 'Persistent cough'),
        new OA\Property(property: 'cancellation_reason', type: 'string', maxLength: 255, example: 'Schedule conflict'),
        new OA\Property(property: 'checked_in_at', type: 'string', format: 'date', example: '2026-06-25'),
    ],
    type: 'object'
)]
class UpdateAppointmentRequest
{
}
