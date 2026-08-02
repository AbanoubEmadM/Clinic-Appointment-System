<?php

namespace App\Http\Controllers\Api\V1\Receptionist;

use App\Http\Controllers\Controller;
use App\Http\Requests\Receptionist\StorePaymentRequest;
use App\Http\Resources\PaymentDetailsResource;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\PaymentService;
use OpenApi\Attributes as OA;

class PaymentController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService
    ) {
    }

    #[OA\Get(
        path: '/receptionist/payments',
        operationId: 'receptionistPaymentsIndex',
        summary: 'List payments',
        description: 'Retrieve a paginated list of payments with invoice, patient, and doctor context. Requires receptionist role.',
        security: [['sanctum' => []]],
        tags: ['Payments'],
        parameters: [
            new OA\Parameter(name: 'page', in: 'query', required: false, description: 'Page number', schema: new OA\Schema(type: 'integer', minimum: 1, example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Payments retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/PaymentDetailsResource')),
                        new OA\Property(property: 'links', ref: '#/components/schemas/PaginationLinks'),
                        new OA\Property(property: 'meta', ref: '#/components/schemas/PaginationMeta'),
                    ]
                )
            ),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthenticated'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound'),
            new OA\Response(response: 422, ref: '#/components/responses/ValidationError'),
            new OA\Response(response: 500, ref: '#/components/responses/ServerError'),
        ]
    )]
    public function index()
    {
        $payments = Payment::with([
            'invoice.appointment.patient.user',
            'invoice.appointment.doctor.user',
        ])
            ->latest()
            ->paginate(15);

        return PaymentDetailsResource::collection($payments);
    }

    #[OA\Get(
        path: '/receptionist/payments/{payment}',
        operationId: 'receptionistPaymentsShow',
        summary: 'Get payment details',
        description: 'Retrieve a single payment with invoice, patient, and doctor details. Requires receptionist role.',
        security: [['sanctum' => []]],
        tags: ['Payments'],
        parameters: [
            new OA\Parameter(name: 'payment', in: 'path', required: true, description: 'Payment ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Payment retrieved successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/PaymentDetailsResource')
            ),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthenticated'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound'),
            new OA\Response(response: 422, ref: '#/components/responses/ValidationError'),
            new OA\Response(response: 500, ref: '#/components/responses/ServerError'),
        ]
    )]
    public function show(Payment $payment)
    {
        $payment->load([
            'invoice.appointment.patient.user',
            'invoice.appointment.doctor.user',
        ]);

        return new PaymentDetailsResource($payment);
    }

    #[OA\Post(
        path: '/receptionist/invoices/{invoice}/payments',
        operationId: 'receptionistPaymentsStore',
        summary: 'Record payment for invoice',
        description: 'Record a payment against an invoice. Validated by StorePaymentRequest. May update invoice status to unpaid, partially_paid, or paid. Requires receptionist role.',
        security: [['sanctum' => []]],
        tags: ['Payments', 'Invoices'],
        parameters: [
            new OA\Parameter(name: 'invoice', in: 'path', required: true, description: 'Invoice ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StorePaymentRequest')
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Payment recorded successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Payment recorded successfully.'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/PaymentDetailsResource'),
                    ]
                )
            ),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthenticated'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound'),
            new OA\Response(response: 422, ref: '#/components/responses/ValidationError'),
            new OA\Response(response: 500, ref: '#/components/responses/ServerError'),
        ]
    )]
    public function store(StorePaymentRequest $request, Invoice $invoice)
    {
        $payment = $this->paymentService->store(
            $invoice,
            $request->validated()
        );

        return response()->json([
            'message' => 'Payment recorded successfully.',
            'data' => new PaymentDetailsResource($payment),
        ], 201);
    }
}
