<?php

namespace App\OpenApi\Requests;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'UpdateDoctorRequest',
    required: [
        'first_name', 'last_name', 'email', 'phone_number', 'is_active', 'user_id',
        'specialty', 'license_number', 'consultation_fee', 'bio',
    ],
    description: 'UpdateDoctorRequest validation rules',
    properties: [
        new OA\Property(property: 'first_name', type: 'string', maxLength: 255, example: 'Jane'),
        new OA\Property(property: 'last_name', type: 'string', maxLength: 255, example: 'Doe'),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'jane.doe@clinic.com'),
        new OA\Property(property: 'phone_number', type: 'string', example: '+201111111111'),
        new OA\Property(property: 'is_active', type: 'boolean', example: true),
        new OA\Property(property: 'user_id', type: 'integer', example: 3),
        new OA\Property(property: 'specialty', type: 'string', maxLength: 255, example: 'Cardiology'),
        new OA\Property(property: 'license_number', type: 'string', maxLength: 255, example: 'MD-12345'),
        new OA\Property(property: 'consultation_fee', type: 'number', format: 'float', minimum: 0, example: 275.00),
        new OA\Property(property: 'bio', type: 'string', maxLength: 255, example: 'Updated bio.'),
    ],
    type: 'object'
)]
class UpdateDoctorRequest
{
}
