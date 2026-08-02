<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'AppointmentDetailsResource',
    description: 'Appointment details resource (App\\Http\\Resources\\AppointmentDetailsResource)',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(
            property: 'status',
            type: 'string',
            enum: [
                'pending_confirmation',
                'scheduled',
                'checked_in',
                'completed',
                'cancelled',
                'no_show',
            ],
            example: 'checked_in'
        ),
        new OA\Property(property: 'scheduled_at', type: 'string', format: 'date-time', example: '2026-06-20T09:00:00Z'),
        new OA\Property(property: 'duration_time', type: 'integer', example: 30),
        new OA\Property(property: 'chief_complaint', type: 'string', nullable: true, example: 'Persistent cough'),
        new OA\Property(property: 'cancellation_reason', type: 'string', nullable: true, example: null),
        new OA\Property(property: 'checked_in_at', type: 'string', format: 'date-time', nullable: true, example: '2026-06-20T08:55:00Z'),
        new OA\Property(property: 'visit', ref: '#/components/schemas/VisitDetailsResource', nullable: true),
        new OA\Property(property: 'doctor', ref: '#/components/schemas/DoctorResource'),
    ],
    type: 'object'
)]
class AppointmentDetailsResource
{
}
