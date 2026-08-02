<?php

namespace App\Http\Controllers\Api\V1\Patient;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class InvoiceController extends Controller
{
    #[OA\Get(
        path: '/patient/payments',
        operationId: 'patientInvoicesIndex',
        summary: 'List my invoices',
        description: 'Retrieve invoices for the authenticated patient. Routed under /patient/payments. Invoice statuses: unpaid, partially_paid, paid.',
        security: [['sanctum' => []]],
        tags: ['Invoices', 'Payments'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Invoices retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/InvoiceDetailsResource')),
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
        $invoices = Invoice::whereHas('appointment', function ($q) {
            $q->where('patient_id', auth()->user()->patient->id);
        })->with(['appointment.doctor.user'])->get();
        return response()->json(['data' => $invoices]);
    }

    #[OA\Get(
        path: '/patient/payments/{payment}',
        operationId: 'patientInvoicesShow',
        summary: 'Get invoice details',
        description: 'Retrieve a single invoice with appointment, doctor, visit prescriptions, and payments. Path parameter is named {payment} by the payments apiResource route.',
        security: [['sanctum' => []]],
        tags: ['Invoices', 'Payments'],
        parameters: [
            new OA\Parameter(name: 'payment', in: 'path', required: true, description: 'Invoice ID (route parameter name is payment)', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Invoice retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', ref: '#/components/schemas/InvoiceDetailsResource'),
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
    public function show(Invoice $invoice)
    {
        $invoice->load([
            'appointment.doctor.user',
            'appointment.visit.prescriptions',
            'payments',
        ])->latest()->get();
        return response()->json(['data' => $invoice]);
    }

}
