<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'PaymentDetailsResource',
    description: 'Payment details resource (App\\Http\\Resources\\PaymentDetailsResource)',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'amount', type: 'number', format: 'float', example: 250.00),
        new OA\Property(
            property: 'payment_method',
            type: 'string',
            enum: ['vodafone_cash', 'instapay', 'debit_card', 'bank_transfer', 'wallet'],
            example: 'instapay'
        ),
        new OA\Property(property: 'transaction_reference', type: 'string', nullable: true, example: 'TXN-987654'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, example: 'Paid in full'),
        new OA\Property(property: 'paid_at', type: 'string', format: 'date-time', nullable: true, example: '2026-06-18T15:30:00Z'),
        new OA\Property(
            property: 'invoice',
            properties: [
                new OA\Property(property: 'id', type: 'integer', example: 1),
                new OA\Property(property: 'total_amount', type: 'number', format: 'float', example: 250.00),
                new OA\Property(
                    property: 'status',
                    type: 'string',
                    enum: ['unpaid', 'partially_paid', 'paid'],
                    example: 'paid'
                ),
            ],
            type: 'object'
        ),
        new OA\Property(
            property: 'patient',
            properties: [
                new OA\Property(property: 'id', type: 'integer', example: 1),
                new OA\Property(property: 'name', type: 'string', example: 'John Smith'),
            ],
            type: 'object'
        ),
        new OA\Property(
            property: 'doctor',
            properties: [
                new OA\Property(property: 'id', type: 'integer', example: 1),
                new OA\Property(property: 'name', type: 'string', example: 'Jane Doe'),
                new OA\Property(property: 'specialty', type: 'string', example: 'Cardiology'),
            ],
            type: 'object'
        ),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-06-18T15:30:00Z'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2026-06-18T15:30:00Z'),
    ],
    type: 'object'
)]
class PaymentDetailsResource
{
}
