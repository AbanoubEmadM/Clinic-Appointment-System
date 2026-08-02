<?php

namespace App\OpenApi\Requests;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'StoreAppointmentRequest',
    required: ['doctor_id', 'scheduled_at'],
    description: 'StoreAppointmentRequest validation rules',
    properties: [
        new OA\Property(property: 'doctor_id', type: 'integer', example: 1),
        new OA\Property(property: 'scheduled_at', type: 'string', format: 'date-time', example: '2026-06-25T10:00:00Z'),
        new OA\Property(property: 'chief_complaint', type: 'string', nullable: true, example: 'Persistent cough for one week'),
    ],
    type: 'object'
)]
class StoreAppointmentRequest
{
}
