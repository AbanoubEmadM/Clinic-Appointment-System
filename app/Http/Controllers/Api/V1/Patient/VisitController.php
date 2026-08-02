<?php

namespace App\Http\Controllers\Api\V1\Patient;

use App\Http\Controllers\Controller;
use App\Http\Resources\VisitDetailsResource;
use App\Models\Appointment;
use App\Models\Visit;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class VisitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    #[OA\Get(
        path: '/patient/visits',
        operationId: 'patientVisitsIndex',
        summary: 'List my visits',
        description: 'Retrieve clinical visits for the authenticated patient.',
        security: [['sanctum' => []]],
        tags: ['Visits'],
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
        $appointments = auth()->user()
            ->patient
            ->appointments()
            ->with(['visit.prescriptions', 'doctor.user'])
            ->get();

        $visits = $appointments->pluck('visit');
        return response()->json(['data' => VisitDetailsResource::collection($visits)]);
    }

    /**
     * Display the specified resource.
     */
    #[OA\Get(
        path: '/patient/visits/{visit}',
        operationId: 'patientVisitsShow',
        summary: 'Get visit details',
        description: 'Retrieve a single visit with prescriptions and doctor details for the authenticated patient.',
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
        $visit->load(['visit.prescriptions', 'doctor.user']);
        return response()->json(['data' => new VisitDetailsResource($visit)]);
    }

}
