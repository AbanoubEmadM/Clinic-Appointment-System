<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\DoctorReview;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class DoctorReviewController extends Controller
{
    #[OA\Get(
        path: '/admin/reviews',
        operationId: 'adminReviewsIndex',
        summary: 'List doctor reviews',
        description: 'Retrieve a paginated list of all doctor reviews. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Reviews', 'Admin'],
        parameters: [
            new OA\Parameter(name: 'page', in: 'query', required: false, description: 'Page number', schema: new OA\Schema(type: 'integer', minimum: 1, example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Reviews retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/ReviewResource')),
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
        $reviews = DoctorReview::paginate(10);
        return response()->json(['data' => $reviews], 200);
    }

    #[OA\Get(
        path: '/admin/reviews/{review}',
        operationId: 'adminReviewsShow',
        summary: 'Get review details',
        description: 'Retrieve a single doctor review with doctor and patient users. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Reviews', 'Admin'],
        parameters: [
            new OA\Parameter(name: 'review', in: 'path', required: true, description: 'Review ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Review retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', ref: '#/components/schemas/ReviewResource'),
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
    public function show(DoctorReview $doctorReview)
    {
        $doctorReview->load([
            'doctor.user',
            'patient.user',
        ]);
        return response()->json(['data' => $doctorReview], 200);
    }

    #[OA\Delete(
        path: '/admin/reviews/{review}',
        operationId: 'adminReviewsDestroy',
        summary: 'Delete review',
        description: 'Delete a doctor review. Requires admin role.',
        security: [['sanctum' => []]],
        tags: ['Reviews', 'Admin'],
        parameters: [
            new OA\Parameter(name: 'review', in: 'path', required: true, description: 'Review ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Review deleted successfully',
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
    public function destroy(DoctorReview $doctorReview)
    {
        $doctorReview->delete();
        return response()->json(['message' => 'Review Deleted Successfully!'], 200);
    }
}
