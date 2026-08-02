<?php

namespace App\Http\Controllers\Api\V1\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patient\AppointmentRequest;
use App\Http\Requests\Patient\StoreAppointmentRequest;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use App\Services\AppointmentService;
use OpenApi\Attributes as OA;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct(
        private AppointmentService $appointmentService
    )
    {}

    #[OA\Get(
        path: '/patient/appointments',
        operationId: 'patientAppointmentsIndex',
        summary: 'List my appointments',
        description: 'Retrieve appointments for the authenticated patient.',
        security: [['sanctum' => []]],
        tags: ['Appointments'],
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
        $appointments = auth()->user()
            ->patient
            ->appointments()
            ->with(['doctor.user'])
            ->latest()
            ->get();
        return response()->json(['data' => new AppointmentResource($appointments)], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    #[OA\Post(
        path: '/patient/appointments',
        operationId: 'patientAppointmentsStore',
        summary: 'Book appointment',
        description: 'Book a new appointment with a doctor. Validated by StoreAppointmentRequest. Initial status is typically pending_confirmation.',
        security: [['sanctum' => []]],
        tags: ['Appointments'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StoreAppointmentRequest')
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Appointment created successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', ref: '#/components/schemas/AppointmentResource'),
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
    public function store(StoreAppointmentRequest $request)
    {
        $appointment = $this->appointmentService->store($request->validated());
        return response()->json(['data' => $appointment], 201);
    }

    /**
     * Display the specified resource.
     */
    #[OA\Get(
        path: '/patient/appointments/{appointment}',
        operationId: 'patientAppointmentsShow',
        summary: 'Get my appointment',
        description: 'Retrieve a single appointment for the authenticated patient.',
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
                        new OA\Property(property: 'data', ref: '#/components/schemas/AppointmentResource'),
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
        $appointment->load(['doctor.user']);
        return response()->json(['data' => $appointment], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    #[OA\Put(
        path: '/patient/appointments/{appointment}',
        operationId: 'patientAppointmentsUpdate',
        summary: 'Update appointment',
        description: 'Update an existing appointment. Validated by AppointmentRequest (documented as UpdateAppointmentRequest).',
        security: [['sanctum' => []]],
        tags: ['Appointments'],
        parameters: [
            new OA\Parameter(name: 'appointment', in: 'path', required: true, description: 'Appointment ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateAppointmentRequest')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Appointment updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', ref: '#/components/schemas/AppointmentResource'),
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
    public function update(AppointmentRequest $request, Appointment $appointment)
    {
        $appointment->update($request->validated());
        return response()->json(['data' => $appointment], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    #[OA\Delete(
        path: '/patient/appointments/{appointment}',
        operationId: 'patientAppointmentsCancel',
        summary: 'Cancel appointment',
        description: 'Cancel an appointment and optionally provide a cancellation reason. Sets status to cancelled.',
        security: [['sanctum' => []]],
        tags: ['Appointments'],
        parameters: [
            new OA\Parameter(name: 'appointment', in: 'path', required: true, description: 'Appointment ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        requestBody: new OA\RequestBody(
            required: false,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'reason', type: 'string', example: 'Schedule conflict'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Appointment cancelled successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')
            ),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthenticated'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound'),
            new OA\Response(response: 422, ref: '#/components/responses/ValidationError'),
            new OA\Response(response: 500, ref: '#/components/responses/ServerError'),
        ]
    )]
    public function cancel(AppointmentRequest $request, Appointment $appointment)
    {
        $appointment->update([
            'status' => 'cancelled',
            'cancellation_reason' => $request->reason,
        ]);
        return response()->json(['message' => 'Appointment Deleted Successfully'], 200);
    }
}
