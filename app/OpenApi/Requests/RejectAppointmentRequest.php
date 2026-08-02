<?php

namespace App\OpenApi\Requests;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'RejectAppointmentRequest',
    required: ['cancellation_reason'],
    description: 'RejectAppointmentRequest validation rules',
    properties: [
        new OA\Property(
            property: 'cancellation_reason',
            type: 'string',
            minLength: 10,
            maxLength: 500,
            example: 'Doctor unavailable due to emergency.'
        ),
    ],
    type: 'object'
)]
class RejectAppointmentRequest
{
}
