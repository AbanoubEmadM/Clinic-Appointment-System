<?php

namespace App\OpenApi\Requests;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'LoginRequest',
    required: ['email', 'password'],
    description: 'LoginRequest validation rules',
    properties: [
        new OA\Property(property: 'email', type: 'string', format: 'email', maxLength: 255, example: 'admin@clinic.com'),
        new OA\Property(property: 'password', type: 'string', minLength: 6, example: 'password'),
    ],
    type: 'object'
)]
class LoginRequest
{
}
