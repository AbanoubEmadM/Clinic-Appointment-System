<?php

namespace App\OpenApi\Requests;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'StoreReviewRequest',
    required: ['doctor_id', 'patient_id', 'appointment_id', 'rating', 'comment'],
    description: 'StoreReviewRequest validation rules',
    properties: [
        new OA\Property(property: 'doctor_id', type: 'integer', example: 1),
        new OA\Property(property: 'patient_id', type: 'integer', example: 5),
        new OA\Property(property: 'appointment_id', type: 'integer', example: 10),
        new OA\Property(property: 'rating', type: 'number', format: 'float', minimum: 1, maximum: 5, example: 5),
        new OA\Property(property: 'comment', type: 'string', minLength: 3, maxLength: 500, example: 'Excellent care and clear explanations.'),
    ],
    type: 'object'
)]
class StoreReviewRequest
{
}
