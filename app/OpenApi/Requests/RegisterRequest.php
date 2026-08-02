<?php

namespace App\OpenApi\Requests;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'RegisterRequest',
    required: ['first_name', 'last_name', 'phone_number', 'email', 'password', 'password_confirmation'],
    description: 'RegisterRequest validation rules',
    properties: [
        new OA\Property(property: 'first_name', type: 'string', maxLength: 255, example: 'John'),
        new OA\Property(property: 'last_name', type: 'string', maxLength: 255, example: 'Smith'),
        new OA\Property(property: 'phone_number', type: 'string', maxLength: 255, example: '+201234567890'),
        new OA\Property(property: 'email', type: 'string', format: 'email', maxLength: 255, example: 'john.smith@example.com'),
        new OA\Property(property: 'password', type: 'string', minLength: 8, example: 'Secret123!'),
        new OA\Property(property: 'password_confirmation', type: 'string', minLength: 8, example: 'Secret123!'),
    ],
    type: 'object'
)]
class RegisterRequest
{
}
