<?php

namespace App\OpenApi\Responses;

use OpenApi\Attributes as OA;

#[OA\Response(
    response: 'NotFound',
    description: 'Resource not found.',
    content: new OA\JsonContent(
        properties: [
            new OA\Property(property: 'message', type: 'string', example: 'No query results for model.'),
        ]
    )
)]
class NotFound
{
}
