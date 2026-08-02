<?php

namespace App\Http\Controllers\Api\V1\Doctor;

use App\Http\Controllers\Controller;
use App\Models\DoctorReview;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class ReviewController extends Controller
{
    #[OA\Get(
        path: '/doctor/reviews',
        operationId: 'doctorReviewsIndex',
        summary: 'List doctor reviews',
        description: 'Retrieve all reviews for the authenticated doctor.',
        security: [['sanctum' => []]],
        tags: ['Reviews'],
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
        $reviews = DoctorReview::where('doctor_id', auth()->user()->doctor->id)->get();
        return response()->json(['data' => $reviews]);
    }
}
