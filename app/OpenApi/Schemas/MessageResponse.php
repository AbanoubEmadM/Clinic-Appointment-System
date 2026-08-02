<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'MessageResponse',
    description: 'Generic message response',
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'Operation completed successfully'),
    ],
    type: 'object'
)]
class MessageResponse
{
}
