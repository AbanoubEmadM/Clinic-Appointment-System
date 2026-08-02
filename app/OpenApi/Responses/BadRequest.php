<?php

namespace App\OpenApi\Responses;

use OpenApi\Attributes as OA;

#[OA\Response(
    response: 'BadRequest',
    description: 'Bad request — the server could not understand the request.',
    content: new OA\JsonContent(
        properties: [
            new OA\Property(property: 'message', type: 'string', example: 'Bad Request'),
        ]
    )
)]
class BadRequest
{
}
