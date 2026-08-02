<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'DoctorDetailsResource',
    description: 'Doctor details resource (App\\Http\\Resources\\DoctorDetailsResource)',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'specialty', type: 'string', example: 'Cardiology'),
        new OA\Property(property: 'license_number', type: 'string', example: 'MD-12345'),
        new OA\Property(property: 'years_of_exp', type: 'integer', example: 10),
        new OA\Property(property: 'consultation_fee', type: 'number', format: 'float', example: 250.00),
        new OA\Property(property: 'bio', type: 'string', example: 'Board-certified cardiologist.'),
        new OA\Property(property: 'user', ref: '#/components/schemas/UserResource'),
        new OA\Property(
            property: 'appointments',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/AppointmentResource'),
            nullable: true
        ),
        new OA\Property(property: 'visit', ref: '#/components/schemas/VisitDetailsResource', nullable: true),
    ],
    type: 'object'
)]
class DoctorDetailsResource
{
}
