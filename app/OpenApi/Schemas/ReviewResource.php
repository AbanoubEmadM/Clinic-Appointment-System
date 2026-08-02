<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ReviewResource',
    description: 'Review resource (App\\Http\\Resources\\ReviewResource)',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'doctor_id', type: 'integer', example: 2),
        new OA\Property(property: 'patient_id', type: 'integer', example: 5),
        new OA\Property(property: 'appointment_id', type: 'integer', example: 10),
        new OA\Property(property: 'comment', type: 'string', example: 'Excellent care and clear explanations.'),
        new OA\Property(property: 'rating', type: 'number', format: 'float', minimum: 1, maximum: 5, example: 4.5),
    ],
    type: 'object'
)]
class ReviewResource
{
}
