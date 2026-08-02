<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'VisitDetailsResource',
    description: 'Visit details resource (App\\Http\\Resources\\VisitDetailsResource)',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'examination_notes', type: 'string', nullable: true, example: 'Patient presents with mild chest pain.'),
        new OA\Property(property: 'diagnosis', type: 'string', example: 'Acute bronchitis'),
        new OA\Property(property: 'treatment_plan', type: 'string', example: 'Rest, fluids, and prescribed antibiotics.'),
        new OA\Property(property: 'follow_up_days', type: 'integer', nullable: true, example: 7),
        new OA\Property(property: 'attachment_url', type: 'string', nullable: true, example: 'https://example.com/files/lab.pdf'),
        new OA\Property(property: 'finalized_at', type: 'string', format: 'date-time', nullable: true, example: '2026-06-18T14:00:00Z'),
        new OA\Property(
            property: 'prescriptions',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/PrescriptionResource')
        ),
        new OA\Property(property: 'doctor', ref: '#/components/schemas/DoctorResource'),
    ],
    type: 'object'
)]
class VisitDetailsResource
{
}
