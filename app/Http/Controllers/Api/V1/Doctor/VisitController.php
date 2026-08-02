<?php

namespace App\Http\Controllers\Api\V1\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\StoreVisitRequest;
use App\Http\Requests\Doctor\UpdateVisitRequest;
use App\Http\Resources\VisitDetailsResource;
use App\Models\Appointment;
use App\Models\Visit;
use App\Services\VisitService;
use OpenApi\Attributes as OA;

class VisitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct(
        protected VisitService $visitService
    ){}

    #[OA\Get(
        path: '/doctor/visits',
        operationId: 'doctorVisitsIndex',
        summary: 'List doctor visits',
        description: 'Retrieve a paginated list of visits belonging to the authenticated doctor.',
        security: [['sanctum' => []]],
        tags: ['Visits'],
        parameters: [
            new OA\Parameter(name: 'page', in: 'query', required: false, description: 'Page number', schema: new OA\Schema(type: 'integer', minimum: 1, example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Visits retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/VisitDetailsResource')),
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
        $doctor = auth()->user()->doctor;

        $visits = Visit::whereHas('appointment', function ($query) use ($doctor) {
            $query->where('doctor_id', $doctor->id);
        })
            ->with(['appointment.patient.user', 'prescriptions'])
            ->latest()
            ->paginate();
        return response()->json(['data' => VisitDetailsResource::collection($visits)]);
    }

    /**
     * Store a newly created resource in storage.
     */
    #[OA\Post(
        path: '/doctor/appointments/{appointment}/visits',
        operationId: 'doctorVisitsStore',
        summary: 'Create visit for appointment',
        description: 'Create a clinical visit with prescriptions for a given appointment. Validated by StoreVisitRequest. Requires doctor role.',
        security: [['sanctum' => []]],
        tags: ['Visits', 'Prescriptions'],
        parameters: [
            new OA\Parameter(name: 'appointment', in: 'path', required: true, description: 'Appointment ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StoreVisitRequest')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Visit created successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', ref: '#/components/schemas/VisitDetailsResource'),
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
    public function store(StoreVisitRequest $request, Appointment $appointment)
    {
        $visit = $this->visitService->store($appointment, $request->validated());
        return response()->json(['data' => new VisitDetailsResource($visit)]);
    }

    /**
     * Display the specified resource.
     */
    #[OA\Get(
        path: '/doctor/visits/{visit}',
        operationId: 'doctorVisitsShow',
        summary: 'Get visit details',
        description: 'Retrieve a single visit with appointment patient and prescriptions for the authenticated doctor.',
        security: [['sanctum' => []]],
        tags: ['Visits'],
        parameters: [
            new OA\Parameter(name: 'visit', in: 'path', required: true, description: 'Visit ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Visit retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', ref: '#/components/schemas/VisitDetailsResource'),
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
    public function show(Visit $visit)
    {
        $visit->load(['appointment.patient.user', 'prescriptions']);
        return response()->json(['data' => new VisitDetailsResource($visit)]);
    }

    /**
     * Update the specified resource in storage.
     */
    #[OA\Put(
        path: '/doctor/visits/{visit}',
        operationId: 'doctorVisitsUpdate',
        summary: 'Update visit',
        description: 'Update a clinical visit and its prescriptions. Validated by UpdateVisitRequest. Requires doctor role.',
        security: [['sanctum' => []]],
        tags: ['Visits', 'Prescriptions'],
        parameters: [
            new OA\Parameter(name: 'visit', in: 'path', required: true, description: 'Visit ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateVisitRequest')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Visit updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Visit updated successfully.'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/VisitDetailsResource'),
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
    public function update(UpdateVisitRequest $request, Visit $visit)
    {
        $visit = $this->visitService->update(
            $visit,
            $request->validated()
        );

        return response()->json([
            'message' => 'Visit updated successfully.',
            'data' => new VisitDetailsResource($visit),
        ]);
    }
}
