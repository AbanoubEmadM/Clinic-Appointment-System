<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'InvoiceDetailsResource',
    description: 'Invoice details resource (App\\Http\\Resources\\InvoiceDetailsResource)',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'amount', type: 'number', format: 'float', example: 250.00),
        new OA\Property(
            property: 'status',
            type: 'string',
            enum: ['unpaid', 'partially_paid', 'paid'],
            example: 'unpaid'
        ),
        new OA\Property(property: 'issued_at', type: 'string', format: 'date-time', example: '2026-06-18T12:00:00Z'),
        new OA\Property(property: 'due_date', type: 'string', format: 'date', example: '2026-06-25'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, example: 'Consultation fee'),
        new OA\Property(property: 'appointment', ref: '#/components/schemas/AppointmentResource'),
        new OA\Property(property: 'patient', ref: '#/components/schemas/PatientResource'),
        new OA\Property(property: 'user', ref: '#/components/schemas/UserResource'),
        new OA\Property(property: 'doctor', ref: '#/components/schemas/DoctorResource'),
    ],
    type: 'object'
)]
class InvoiceDetailsResource
{
}
