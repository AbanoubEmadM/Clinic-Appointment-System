<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'PrescriptionResource',
    description: 'Prescription resource (App\\Http\\Resources\\PrescriptionResource)',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'visit_id', type: 'integer', example: 5),
        new OA\Property(property: 'medication_name', type: 'string', example: 'Amoxicillin'),
        new OA\Property(property: 'dosage', type: 'string', example: '500mg'),
        new OA\Property(property: 'frequency', type: 'string', example: 'Twice daily'),
    ],
    type: 'object'
)]
class PrescriptionResource
{
}
