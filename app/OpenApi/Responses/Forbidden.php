<?php

namespace App\OpenApi\Responses;

use OpenApi\Attributes as OA;

#[OA\Response(
    response: 'Forbidden',
    description: 'Forbidden — authenticated user lacks the required role or permission.',
    content: new OA\JsonContent(
        properties: [
            new OA\Property(property: 'message', type: 'string', example: 'This action is unauthorized.'),
        ]
    )
)]
class Forbidden
{
}
