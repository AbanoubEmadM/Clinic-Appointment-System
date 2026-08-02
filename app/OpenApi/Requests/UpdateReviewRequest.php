<?php

namespace App\OpenApi\Requests;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'UpdateReviewRequest',
    required: ['rating', 'comment'],
    description: 'UpdateReviewRequest validation rules',
    properties: [
        new OA\Property(property: 'rating', type: 'number', format: 'float', minimum: 1, maximum: 5, example: 4),
        new OA\Property(property: 'comment', type: 'string', minLength: 3, maxLength: 500, example: 'Good experience overall.'),
    ],
    type: 'object'
)]
class UpdateReviewRequest
{
}
