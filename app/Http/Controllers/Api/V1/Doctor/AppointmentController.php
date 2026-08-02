<?php

namespace App\Http\Controllers\Api\V1\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    #[OA\Get(
        path: '/doctor/appointments',
        operationId: 'doctorAppointmentsIndex',
        summary: 'List doctor appointments',
        description: 'Retrieve a paginated list of appointments for the authenticated doctor.',
        security: [['sanctum' => []]],
        tags: ['Appointments'],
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
        $appointments = Appointment::where('doctor_id', auth()->user()->doctor->id)
            ->with('patient.user')
            ->latest('scheduled_at')
            ->paginate();
        return response()->json(['data' => $appointments]);
    }

    /**
     * Display the specified resource.
     */
    #[OA\Get(
        path: '/doctor/appointments/{appointment}',
        operationId: 'doctorAppointmentsShow',
        summary: 'Get doctor appointment details',
        description: 'Retrieve a single appointment with patient and visit prescriptions for the authenticated doctor.',
        security: [['sanctum' => []]],
        tags: ['Appointments'],
        parameters: [
            new OA\Parameter(name: 'appointment', in: 'path', required: true, description: 'Appointment ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Appointment retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', ref: '#/components/schemas/AppointmentDetailsResource'),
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
        $appointment->load(['patient', 'visit.prescriptions']);
    }
}
