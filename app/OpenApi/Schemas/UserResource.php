<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'UserResource',
    description: 'User resource (App\\Http\\Resources\\UserResource)',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'first_name', type: 'string', example: 'Jane'),
        new OA\Property(property: 'last_name', type: 'string', example: 'Doe'),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'jane.doe@example.com'),
        new OA\Property(
            property: 'role',
            type: 'string',
            enum: ['admin', 'doctor', 'patient', 'receptionist'],
            example: 'doctor'
        ),
        new OA\Property(property: 'created_at', type: 'string', example: '2026-01-15 10:30:00'),
    ],
    type: 'object'
)]
class UserResource
{
}
