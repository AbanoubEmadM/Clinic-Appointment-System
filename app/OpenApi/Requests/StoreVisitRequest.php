<?php

namespace App\OpenApi\Requests;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'StoreVisitRequest',
    required: ['diagnosis', 'treatment_plan', 'prescriptions'],
    description: 'StoreVisitRequest validation rules',
    properties: [
        new OA\Property(property: 'diagnosis', type: 'string', maxLength: 1000, example: 'Acute bronchitis'),
        new OA\Property(property: 'treatment_plan', type: 'string', maxLength: 2000, example: 'Rest and antibiotics for 7 days.'),
        new OA\Property(property: 'attachment_url', type: 'string', format: 'uri', nullable: true, example: 'https://example.com/files/lab.pdf'),
        new OA\Property(property: 'finalized_at', type: 'string', format: 'date', nullable: true, example: '2026-06-20'),
        new OA\Property(
            property: 'prescriptions',
            type: 'array',
            minItems: 1,
            items: new OA\Items(
                required: ['medication_name', 'dosage', 'frequency'],
                properties: [
                    new OA\Property(property: 'medication_name', type: 'string', maxLength: 255, example: 'Amoxicillin'),
                    new OA\Property(property: 'dosage', type: 'string', maxLength: 100, example: '500mg'),
                    new OA\Property(property: 'frequency', type: 'string', maxLength: 100, example: 'Twice daily'),
                ],
                type: 'object'
            )
        ),
    ],
    type: 'object'
)]
class StoreVisitRequest
{
}
