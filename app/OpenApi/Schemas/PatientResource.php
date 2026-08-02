<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'PatientResource',
    description: 'Patient resource (App\\Http\\Resources\\PatientResource)',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'full_name', type: 'string', example: 'John Smith'),
        new OA\Property(property: 'date_of_birth', type: 'string', format: 'date', example: '1990-05-20'),
        new OA\Property(property: 'gender', type: 'string', example: 'male'),
        new OA\Property(property: 'blood_type', type: 'string', example: 'O+'),
        new OA\Property(property: 'allergies', type: 'string', example: 'Penicillin'),
        new OA\Property(property: 'chronic_conditions', type: 'string', example: 'Hypertension'),
        new OA\Property(property: 'emergency_contact', type: 'string', example: '+201234567890'),
        new OA\Property(property: 'user', ref: '#/components/schemas/UserResource'),
    ],
    type: 'object'
)]
class PatientResource
{
}
