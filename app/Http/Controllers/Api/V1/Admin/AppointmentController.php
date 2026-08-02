<?php
namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\AppointmentDetailsResource;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use OpenApi\Attributes as OA;

class AppointmentController extends Controller
{
    #[OA\Get(
        path: '/admin/appointments',
        operationId: 'adminAppointmentsIndex',
        summary: 'List appointments',
        description: 'Retrieve a paginated list of all clinic appointments. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Appointments', 'Admin'],
        parameters: [
            new OA\Parameter(name: 'page', in: 'query', required: false, description: 'Page number', schema: new OA\Schema(type: 'integer', minimum: 1, example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Appointments retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/AppointmentResource')),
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
        $appointments = Appointment::with(['doctor', 'patient', 'doctor.user'])
            ->paginate(10);
        return response()->json([
            'data' => AppointmentResource::collection($appointments),
        ]);
    }

    #[OA\Get(
        path: '/admin/appointments/{appointment}',
        operationId: 'adminAppointmentsShow',
        summary: 'Get appointment details',
        description: 'Retrieve a single appointment with visit, doctor, patient, and invoice relations. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Appointments', 'Admin'],
        parameters: [
            new OA\Parameter(name: 'appointment', in: 'path', required: true, description: 'Appointment ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Appointment retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'appointment', ref: '#/components/schemas/AppointmentDetailsResource'),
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
    public function show(Appointment $appointment)
    {
        $appointment->load(['patient.user', 'doctor.user', 'visit.prescriptions', 'invoice.payment']);
        return response()->json(['appointment' => new AppointmentDetailsResource($appointment)]);
    }
}
