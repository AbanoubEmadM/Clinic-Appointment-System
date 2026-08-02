<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDoctorRequest;
use App\Http\Requests\Doctor\UpdateDoctorRequest;
use App\Http\Resources\DoctorDetailsResource;
use App\Http\Resources\DoctorResource;
use App\Models\Doctor;
use App\Services\DoctorService;
use OpenApi\Attributes as OA;

class DoctorController extends Controller
{
    public function __construct(
        private DoctorService $doctorService
) {}

    #[OA\Get(
        path: '/admin/doctors',
        operationId: 'adminDoctorsIndex',
        summary: 'List doctors',
        description: 'Retrieve a paginated list of doctors with associated user details. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Doctors', 'Admin'],
        parameters: [
            new OA\Parameter(name: 'page', in: 'query', required: false, description: 'Page number', schema: new OA\Schema(type: 'integer', minimum: 1, example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Doctors retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/DoctorDetailsResource')),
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
        $doctors = Doctor::with(['user:first_name,last_name,email'])->paginate(15);
        return response()->json(['data' => DoctorDetailsResource::collection($doctors)]);
    }

    #[OA\Get(
        path: '/admin/doctors/{doctor}',
        operationId: 'adminDoctorsShow',
        summary: 'Get doctor details',
        description: 'Retrieve a single doctor including user and appointments. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Doctors', 'Admin'],
        parameters: [
            new OA\Parameter(name: 'doctor', in: 'path', required: true, description: 'Doctor ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Doctor retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', ref: '#/components/schemas/DoctorDetailsResource'),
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
    public function show(Doctor $doctor)
    {
        $doctor->load(['user', 'appointments.visit']);
        return response()->json(['data' => new DoctorDetailsResource($doctor)]);
    }

    #[OA\Post(
        path: '/admin/doctors',
        operationId: 'adminDoctorsStore',
        summary: 'Create doctor',
        description: 'Create a new doctor account and profile. Validated by StoreDoctorRequest. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Doctors', 'Admin'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StoreDoctorRequest')
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Doctor created successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Doctor created successfully'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/DoctorResource'),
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
    public function store(StoreDoctorRequest $request)
    {
        $doctor = $this->doctorService->store($request->validated());
        return response()->json([
            'message' => 'Doctor created successfully',
            'data' => new DoctorResource($doctor)
        ], 201);
    }

    #[OA\Put(
        path: '/admin/doctors/{doctor}',
        operationId: 'adminDoctorsUpdate',
        summary: 'Update doctor',
        description: 'Update an existing doctor. Validated by UpdateDoctorRequest. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Doctors', 'Admin'],
        parameters: [
            new OA\Parameter(name: 'doctor', in: 'path', required: true, description: 'Doctor ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateDoctorRequest')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Doctor updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', ref: '#/components/schemas/DoctorResource'),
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
    public function update(UpdateDoctorRequest $request, Doctor $doctor)
    {
        $doctor = $this->doctorService->update($request->validated(), $doctor);
        return response()->json(['data' => $doctor]);

    }

    #[OA\Delete(
        path: '/admin/doctors/{doctor}',
        operationId: 'adminDoctorsDestroy',
        summary: 'Delete doctor',
        description: 'Delete a doctor profile. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Doctors', 'Admin'],
        parameters: [
            new OA\Parameter(name: 'doctor', in: 'path', required: true, description: 'Doctor ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Doctor deleted successfully',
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
    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return response()->json(['message' => 'Doctor deleted successfully']);
    }

    #[OA\Patch(
        path: '/admin/doctors/{doctor}/status',
        operationId: 'adminDoctorsUpdateStatus',
        summary: 'Toggle doctor active status',
        description: 'Toggle the associated user is_active flag for a doctor. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Doctors', 'Admin'],
        parameters: [
            new OA\Parameter(name: 'doctor', in: 'path', required: true, description: 'Doctor ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Doctor status changed successfully',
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
    public function updateStatus(Doctor $doctor)
    {
        $doctor->user->update(['is_active' => !$doctor->user->is_active]);
        return response()->json(['message' => 'Doctor Status Changed successfully']);
    }
}
