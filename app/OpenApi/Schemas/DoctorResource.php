<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'DoctorResource',
    description: 'Doctor resource (App\\Http\\Resources\\DoctorResource)',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'specialty', type: 'string', example: 'Cardiology'),
        new OA\Property(property: 'license_number', type: 'string', example: 'MD-12345'),
        new OA\Property(property: 'years_of_exp', type: 'integer', example: 10),
        new OA\Property(property: 'consultation_fee', type: 'number', format: 'float', example: 250.00),
        new OA\Property(property: 'bio', type: 'string', example: 'Board-certified cardiologist.'),
        new OA\Property(property: 'user', ref: '#/components/schemas/UserResource'),
    ],
    type: 'object'
)]
class DoctorResource
{
}
