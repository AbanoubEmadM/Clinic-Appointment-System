<?php

namespace App\OpenApi\Requests;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'StorePaymentRequest',
    required: ['amount', 'payment_method'],
    description: 'StorePaymentRequest validation rules',
    properties: [
        new OA\Property(property: 'amount', type: 'number', format: 'float', minimum: 0.01, example: 250.00),
        new OA\Property(
            property: 'payment_method',
            type: 'string',
            enum: ['cash', 'credit_card', 'debit_card', 'bank_transfer', 'wallet'],
            example: 'debit_card',
            description: 'Validated by StorePaymentRequest Rule::in. Domain payment methods also include vodafone_cash and instapay.'
        ),
        new OA\Property(property: 'transaction_reference', type: 'string', maxLength: 255, nullable: true, example: 'TXN-987654'),
        new OA\Property(property: 'notes', type: 'string', maxLength: 1000, nullable: true, example: 'Paid in full at reception'),
        new OA\Property(property: 'paid_at', type: 'string', format: 'date-time', nullable: true, example: '2026-06-18T15:30:00Z'),
    ],
    type: 'object'
)]
class StorePaymentRequest
{
}
