<?php

namespace App\OpenApi\Requests;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'UpdatePatientRequest',
    required: [
        'first_name', 'last_name', 'email', 'phone_number', 'is_active', 'password',
        'full_name', 'date_of_birth', 'gender', 'blood_type', 'allergies',
        'chronic_conditions', 'emergency_contact',
    ],
    description: 'UpdatePatientRequest validation rules',
    properties: [
        new OA\Property(property: 'first_name', type: 'string', maxLength: 255, example: 'John'),
        new OA\Property(property: 'last_name', type: 'string', maxLength: 255, example: 'Smith'),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'john.smith@example.com'),
        new OA\Property(property: 'phone_number', type: 'string', example: '+201234567890'),
        new OA\Property(property: 'is_active', type: 'boolean', example: true),
        new OA\Property(property: 'password', type: 'string', minLength: 8, example: 'Secret123!'),
        new OA\Property(property: 'full_name', type: 'string', maxLength: 255, example: 'John Smith'),
        new OA\Property(property: 'date_of_birth', type: 'string', format: 'date', example: '1990-05-20'),
        new OA\Property(property: 'gender', type: 'string', maxLength: 6, example: 'male'),
        new OA\Property(property: 'blood_type', type: 'string', maxLength: 3, example: 'O+'),
        new OA\Property(property: 'allergies', type: 'string', maxLength: 255, example: 'Penicillin'),
        new OA\Property(property: 'chronic_conditions', type: 'string', maxLength: 255, example: 'None'),
        new OA\Property(property: 'emergency_contact', type: 'string', maxLength: 255, example: '+209876543210'),
    ],
    type: 'object'
)]
class UpdatePatientRequest
{
}
