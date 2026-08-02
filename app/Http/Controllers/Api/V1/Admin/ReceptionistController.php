<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreReceptionistRequest;
use App\Http\Requests\Admin\UpdateReceptionistRequest;
use App\Models\Receptionist;
use App\Services\ReceptionistService;
use OpenApi\Attributes as OA;

class ReceptionistController extends Controller
{
    public function __construct(
        private ReceptionistService $receptionistService,
    ){}

    #[OA\Get(
        path: '/admin/receptionists',
        operationId: 'adminReceptionistsIndex',
        summary: 'List receptionists',
        description: 'Retrieve a paginated list of receptionists with user details. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Receptionists', 'Admin'],
        parameters: [
            new OA\Parameter(name: 'page', in: 'query', required: false, description: 'Page number', schema: new OA\Schema(type: 'integer', minimum: 1, example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Receptionists retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 1),
                                    new OA\Property(property: 'user_id', type: 'integer', example: 8),
                                    new OA\Property(property: 'user', ref: '#/components/schemas/UserResource'),
                                ],
                                type: 'object'
                            )
                        ),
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
        $receptionists = Receptionist::with(['user'])->paginate();
        return response()->json(['data' => $receptionists]);
    }

    #[OA\Get(
        path: '/admin/receptionists/{receptionist}',
        operationId: 'adminReceptionistsShow',
        summary: 'Get receptionist details',
        description: 'Retrieve a single receptionist with user details. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Receptionists', 'Admin'],
        parameters: [
            new OA\Parameter(name: 'receptionist', in: 'path', required: true, description: 'Receptionist ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Receptionist retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'user_id', type: 'integer', example: 8),
                                new OA\Property(property: 'user', ref: '#/components/schemas/UserResource'),
                            ],
                            type: 'object'
                        ),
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
    public function show(Receptionist $receptionist)
    {
        $receptionist->load(['user']);
        return response()->json(['data' => $receptionist]);
    }

    #[OA\Post(
        path: '/admin/receptionists',
        operationId: 'adminReceptionistsStore',
        summary: 'Create receptionist',
        description: 'Create a new receptionist. Request body fields reflect ReceptionistService (StoreReceptionistRequest rules are currently empty). Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Receptionists', 'Admin'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StoreReceptionistRequest')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Receptionist created successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'object', nullable: true),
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
    public function store(StoreReceptionistRequest $request)
    {
        $receptionist = $this->receptionistService->store($request->validated());
        return response()->json(['data' => $receptionist]);
    }

    #[OA\Put(
        path: '/admin/receptionists/{receptionist}',
        operationId: 'adminReceptionistsUpdate',
        summary: 'Update receptionist',
        description: 'Update an existing receptionist. Request body fields reflect ReceptionistService (UpdateReceptionistRequest rules are currently empty). Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Receptionists', 'Admin'],
        parameters: [
            new OA\Parameter(name: 'receptionist', in: 'path', required: true, description: 'Receptionist ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateReceptionistRequest')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Receptionist updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'user_id', type: 'integer', example: 8),
                                new OA\Property(property: 'user', ref: '#/components/schemas/UserResource'),
                            ],
                            type: 'object'
                        ),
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
    public function update(UpdateReceptionistRequest $request, Receptionist $receptionist)
    {
        $receptionist = $this->receptionistService->update($request->validated(), $receptionist);
        return response()->json(['data' => $receptionist]);
    }

    #[OA\Delete(
        path: '/admin/receptionists/{receptionist}',
        operationId: 'adminReceptionistsDestroy',
        summary: 'Delete receptionist',
        description: 'Delete a receptionist profile. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Receptionists', 'Admin'],
        parameters: [
            new OA\Parameter(name: 'receptionist', in: 'path', required: true, description: 'Receptionist ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Receptionist deleted successfully',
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
    public function destroy(Receptionist $receptionist)
    {
        $receptionist->delete();
        return response()->json(['message' => 'Successfully deleted receptionist']);
    }

    #[OA\Patch(
        path: '/admin/receptionists/{receptionist}/status',
        operationId: 'adminReceptionistsUpdateStatus',
        summary: 'Toggle receptionist active status',
        description: 'Toggle the associated user is_active flag for a receptionist. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Receptionists', 'Admin'],
        parameters: [
            new OA\Parameter(name: 'receptionist', in: 'path', required: true, description: 'Receptionist ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Receptionist status changed successfully',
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
    public function updateStatus(Receptionist $receptionist)
    {
        $receptionist->user->update(['is_active' => !$receptionist->user->is_active]);
        return response()->json(['message' => 'Receptionist Status Changed successfully']);
    }

}
