<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class VisitController extends Controller
{
    #[OA\Get(
        path: '/admin/visits',
        operationId: 'adminVisitsIndex',
        summary: 'List visits',
        description: 'Retrieve a paginated list of all clinical visits. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Visits', 'Admin'],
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
        $visits = Visit::paginate(10);
        return response()->json(['data' => $visits], 200);
    }

    #[OA\Get(
        path: '/admin/visits/{visit}',
        operationId: 'adminVisitsShow',
        summary: 'Get visit details',
        description: 'Retrieve a single visit with related appointment doctor and patient users. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Visits', 'Admin'],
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
        $visit->load([
            'appointment.doctor.user:id,first_name,last_name',
            'appointment.patient.user:id,first_name,last_name',
        ]);
        return response()->json(['data' => $visit], 200);
    }
}
