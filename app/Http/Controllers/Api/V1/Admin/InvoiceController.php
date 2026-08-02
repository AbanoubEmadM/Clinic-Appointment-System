<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\InvoiceDetailsResource;
use App\Models\Invoice;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class InvoiceController extends Controller
{
    #[OA\Get(
        path: '/admin/invoices',
        operationId: 'adminInvoicesIndex',
        summary: 'List invoices',
        description: 'Retrieve a paginated list of all invoices. Requires admin role. Invoice statuses: unpaid, partially_paid, paid.',
        security: [['sanctum' => []]],
        tags: ['Invoices', 'Admin'],
        parameters: [
            new OA\Parameter(name: 'page', in: 'query', required: false, description: 'Page number', schema: new OA\Schema(type: 'integer', minimum: 1, example: 1)),
        ],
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
        $invoices = Invoice::paginate(10);
        return response()->json(['data' => $invoices]);
    }

    #[OA\Get(
        path: '/admin/invoices/{invoice}',
        operationId: 'adminInvoicesShow',
        summary: 'Get invoice details',
        description: 'Retrieve a single invoice with appointment, patient, doctor, and visit relations. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Invoices', 'Admin'],
        parameters: [
            new OA\Parameter(name: 'invoice', in: 'path', required: true, description: 'Invoice ID', schema: new OA\Schema(type: 'integer', example: 1)),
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
            'appointment:id,patient_id,doctor_id',
            'appointment.patient:id,user_id',
            'appointment.patient.user:id,first_name,last_name',
            'appointment.doctor:id,user_id,specialty',
            'appointment.doctor.user:id,first_name,last_name',
            'appointment.visit:id,appointment_id',
            'appointment.visit.prescriptions:id,visit_id,medication_name,dosage',
            ]);
        return response()->json(['data' => $invoice]);
    }
}
