<?php

namespace App\OpenApi\Requests;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'UpdateReceptionistRequest',
    required: ['firstname', 'lastname', 'email', 'password', 'phone'],
    description: 'UpdateReceptionistRequest — FormRequest rules are currently empty; fields reflect ReceptionistService expectations.',
    properties: [
        new OA\Property(property: 'firstname', type: 'string', example: 'Sara'),
        new OA\Property(property: 'lastname', type: 'string', example: 'Ali'),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'sara.ali@clinic.com'),
        new OA\Property(property: 'password', type: 'string', example: 'Secret123!'),
        new OA\Property(property: 'phone', type: 'string', example: '+201555555555'),
    ],
    type: 'object'
)]
class UpdateReceptionistRequest
{
}
