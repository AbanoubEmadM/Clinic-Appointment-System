<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'PaginationLinks',
    description: 'Laravel LengthAwarePaginator links block',
    properties: [
        new OA\Property(property: 'first', type: 'string', nullable: true, example: 'http://localhost/api/v1/admin/patients?page=1'),
        new OA\Property(property: 'last', type: 'string', nullable: true, example: 'http://localhost/api/v1/admin/patients?page=5'),
        new OA\Property(property: 'prev', type: 'string', nullable: true, example: null),
        new OA\Property(property: 'next', type: 'string', nullable: true, example: 'http://localhost/api/v1/admin/patients?page=2'),
    ],
    type: 'object'
)]
class PaginationLinks
{
}
