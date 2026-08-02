<?php

namespace App\OpenApi\Requests;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'StoreDoctorRequest',
    required: [
        'first_name', 'last_name', 'email', 'password', 'phone_number',
        'is_active', 'yoe', 'specialty', 'license_number', 'consultation_fee', 'bio',
    ],
    description: 'StoreDoctorRequest validation rules',
    properties: [
        new OA\Property(property: 'first_name', type: 'string', example: 'Jane'),
        new OA\Property(property: 'last_name', type: 'string', example: 'Doe'),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'jane.doe@clinic.com'),
        new OA\Property(property: 'password', type: 'string', minLength: 8, example: 'Secret123!'),
        new OA\Property(property: 'phone_number', type: 'string', example: '+201111111111'),
        new OA\Property(property: 'is_active', type: 'boolean', example: true),
        new OA\Property(property: 'yoe', type: 'integer', example: 10, description: 'Years of experience'),
        new OA\Property(property: 'specialty', type: 'string', maxLength: 255, example: 'Cardiology'),
        new OA\Property(property: 'license_number', type: 'string', maxLength: 255, example: 'MD-12345'),
        new OA\Property(property: 'consultation_fee', type: 'number', format: 'float', minimum: 0, example: 250.00),
        new OA\Property(property: 'bio', type: 'string', maxLength: 255, example: 'Board-certified cardiologist.'),
    ],
    type: 'object'
)]
class StoreDoctorRequest
{
}
