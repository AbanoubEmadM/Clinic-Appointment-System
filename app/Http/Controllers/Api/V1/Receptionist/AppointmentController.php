<?php

namespace App\Http\Controllers\Api\V1\Receptionist;

use App\Http\Controllers\Controller;
use App\Http\Requests\Receptionist\RejectAppointmentRequest;
use App\Http\Resources\AppointmentDetailsResource;
use App\Models\Appointment;
use App\Services\ReceptionistAppointmentService;
use OpenApi\Attributes as OA;

class AppointmentController extends Controller
{
    public function __construct(
        protected ReceptionistAppointmentService $appointmentService
    ) {
    }

    #[OA\Get(
        path: '/receptionist/appointments',
        operationId: 'receptionistAppointmentsIndex',
        summary: 'List appointments',
        description: 'Retrieve a paginated list of appointments for reception desk management. Requires receptionist role.',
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
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/AppointmentDetailsResource')),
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
        $appointments = Appointment::with([
            'patient.user',
            'doctor.user',
        ])
            ->latest('scheduled_at')
            ->paginate(15);

        return AppointmentDetailsResource::collection($appointments);
    }

    #[OA\Get(
        path: '/receptionist/appointments/{appointment}',
        operationId: 'receptionistAppointmentsShow',
        summary: 'Get appointment details',
        description: 'Retrieve a single appointment with patient, doctor, and visit details. Requires receptionist role.',
        security: [['sanctum' => []]],
        tags: ['Appointments'],
        parameters: [
            new OA\Parameter(name: 'appointment', in: 'path', required: true, description: 'Appointment ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Appointment retrieved successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/AppointmentDetailsResource')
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
        $appointment->load([
            'patient.user',
            'doctor.user',
            'visit.prescriptions',
        ]);

        return new AppointmentDetailsResource($appointment);
    }

    #[OA\Patch(
        path: '/receptionist/appointments/{appointment}/confirm',
        operationId: 'receptionistAppointmentsConfirm',
        summary: 'Confirm appointment',
        description: 'Confirm a pending appointment (status becomes scheduled/confirmed). Requires receptionist role.',
        security: [['sanctum' => []]],
        tags: ['Appointments'],
        parameters: [
            new OA\Parameter(name: 'appointment', in: 'path', required: true, description: 'Appointment ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Appointment confirmed successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Appointment confirmed successfully.'),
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
    public function confirm(Appointment $appointment)
    {
        $appointment = $this->appointmentService->confirm($appointment);

        return response()->json([
            'message' => 'Appointment confirmed successfully.',
            'data' => new AppointmentDetailsResource($appointment),
        ]);
    }

    #[OA\Patch(
        path: '/receptionist/appointments/{appointment}/reject',
        operationId: 'receptionistAppointmentsReject',
        summary: 'Reject appointment',
        description: 'Reject/cancel an appointment with a cancellation reason. Validated by RejectAppointmentRequest. Requires receptionist role.',
        security: [['sanctum' => []]],
        tags: ['Appointments'],
        parameters: [
            new OA\Parameter(name: 'appointment', in: 'path', required: true, description: 'Appointment ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/RejectAppointmentRequest')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Appointment rejected successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Appointment rejected successfully.'),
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
    public function reject(
        RejectAppointmentRequest $request,
        Appointment $appointment
    ) {
        $appointment = $this->appointmentService->reject(
            $appointment,
            $request->validated()
        );

        return response()->json([
            'message' => 'Appointment rejected successfully.',
            'data' => new AppointmentDetailsResource($appointment),
        ]);
    }

    #[OA\Patch(
        path: '/receptionist/appointments/{appointment}/check-in',
        operationId: 'receptionistAppointmentsCheckIn',
        summary: 'Check in patient',
        description: 'Mark an appointment as checked_in when the patient arrives. Requires receptionist role.',
        security: [['sanctum' => []]],
        tags: ['Appointments'],
        parameters: [
            new OA\Parameter(name: 'appointment', in: 'path', required: true, description: 'Appointment ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Patient checked in successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Patient checked in successfully.'),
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
    public function checkIn(Appointment $appointment)
    {
        $appointment = $this->appointmentService->checkIn($appointment);

        return response()->json([
            'message' => 'Patient checked in successfully.',
            'data' => new AppointmentDetailsResource($appointment),
        ]);
    }

    #[OA\Patch(
        path: '/receptionist/appointments/{appointment}/no-show',
        operationId: 'receptionistAppointmentsNoShow',
        summary: 'Mark appointment as no-show',
        description: 'Mark an appointment as no_show when the patient does not attend. Requires receptionist role.',
        security: [['sanctum' => []]],
        tags: ['Appointments'],
        parameters: [
            new OA\Parameter(name: 'appointment', in: 'path', required: true, description: 'Appointment ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Appointment marked as no-show',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Appointment marked as no-show.'),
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
    public function markNoShow(Appointment $appointment)
    {
        $appointment = $this->appointmentService->markNoShow($appointment);

        return response()->json([
            'message' => 'Appointment marked as no-show.',
            'data' => new AppointmentDetailsResource($appointment),
        ]);
    }
}
