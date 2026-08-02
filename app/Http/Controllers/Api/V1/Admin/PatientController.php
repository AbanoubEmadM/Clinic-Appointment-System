<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePatientRequest;
use App\Http\Requests\Patient\UpdatePatientRequest;
use App\Http\Resources\PatientResource;
use App\Models\Patient;
use App\Services\PatientService;
use OpenApi\Attributes as OA;

class PatientController extends Controller
{
    public function __construct(
        private PatientService $patientService,
    ){}

    /**
     * Display a listing of the resource.
     */
    #[OA\Get(
        path: '/admin/patients',
        operationId: 'adminPatientsIndex',
        summary: 'List patients',
        description: 'Retrieve a paginated list of patients with user details. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Patients', 'Admin'],
        parameters: [
            new OA\Parameter(name: 'page', in: 'query', required: false, description: 'Page number', schema: new OA\Schema(type: 'integer', minimum: 1, example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Patients retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/PatientResource')),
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
        $patients = Patient::with(['user'])
            ->paginate();
        return response()->json(['data' => PatientResource::collection($patients)]);
    }

    /**
     * Store a newly created resource in storage.
     */
    #[OA\Post(
        path: '/admin/patients',
        operationId: 'adminPatientsStore',
        summary: 'Create patient',
        description: 'Create a new patient account and medical profile. Validated by StorePatientRequest. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Patients', 'Admin'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StorePatientRequest')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Patient created successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', ref: '#/components/schemas/PatientResource'),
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
    public function store(StorePatientRequest $request)
    {
        $patient = $this->patientService->store($request->validated());
        return response()->json(['data' => new PatientResource($patient)]);
    }

    /**
     * Display the specified resource.
     */
    #[OA\Get(
        path: '/admin/patients/{patient}',
        operationId: 'adminPatientsShow',
        summary: 'Get patient details',
        description: 'Retrieve a single patient with user details. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Patients', 'Admin'],
        parameters: [
            new OA\Parameter(name: 'patient', in: 'path', required: true, description: 'Patient ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Patient retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', ref: '#/components/schemas/PatientResource'),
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
    public function show(Patient $patient)
    {
        $patient->load(['user'])
            ->findOrFail($patient->id);
        return response()->json(['data' => new PatientResource($patient)]);

    }
    /**
     * Update the specified resource in storage.
     */
    #[OA\Put(
        path: '/admin/patients/{patient}',
        operationId: 'adminPatientsUpdate',
        summary: 'Update patient',
        description: 'Update an existing patient. Validated by UpdatePatientRequest. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Patients', 'Admin'],
        parameters: [
            new OA\Parameter(name: 'patient', in: 'path', required: true, description: 'Patient ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdatePatientRequest')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Patient updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', ref: '#/components/schemas/PatientResource'),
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
    public function update(UpdatePatientRequest $request, Patient $patient)
    {
        $patient = $this->patientService->update($request->validated(), $patient);
        return response()->json(['data' => new PatientResource($patient)]);
    }

    /**
     * Remove the specified resource from storage.
     */
    #[OA\Delete(
        path: '/admin/patients/{patient}',
        operationId: 'adminPatientsDestroy',
        summary: 'Delete patient',
        description: 'Delete a patient profile. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Patients', 'Admin'],
        parameters: [
            new OA\Parameter(name: 'patient', in: 'path', required: true, description: 'Patient ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Patient deleted successfully',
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
    public function destroy(Patient $patient)
    {
        $patient = Patient::findOrFail($patient->id);
        $patient->delete();
        return response()->json(['message' => 'Patient deleted successfully']);
    }

    #[OA\Patch(
        path: '/admin/patients/{patient}/status',
        operationId: 'adminPatientsUpdateStatus',
        summary: 'Toggle patient active status',
        description: 'Toggle the associated user is_active flag for a patient. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Patients', 'Admin'],
        parameters: [
            new OA\Parameter(name: 'patient', in: 'path', required: true, description: 'Patient ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Patient status changed successfully',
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
    public function updateStatus(Patient $patient)
    {
        $patient->user->update(['is_active' => !$patient->user->is_active]);
        return response()->json(['message' => 'Patient Status Changed successfully']);
    }
}
