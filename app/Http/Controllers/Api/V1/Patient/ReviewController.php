<?php

namespace App\Http\Controllers\Api\V1\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patient\StoreReviewRequest;
use App\Http\Requests\Patient\UpdateReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Models\DoctorReview;
use App\Services\ReviewService;
use OpenApi\Attributes as OA;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct(
        private ReviewService $reviewService,
    ){}

    #[OA\Get(
        path: '/patient/reviews',
        operationId: 'patientReviewsIndex',
        summary: 'List my reviews',
        description: 'Retrieve all reviews submitted by the authenticated patient.',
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
        $reviews = DoctorReview::where('patient_id', auth()->user()->patient->id)->get();
        return response()->json(['data' => $reviews]);
    }

    /**
     * Store a newly created resource in storage.
     */
    #[OA\Post(
        path: '/patient/reviews',
        operationId: 'patientReviewsStore',
        summary: 'Create review',
        description: 'Submit a review for a doctor after an appointment. Validated by StoreReviewRequest.',
        security: [['sanctum' => []]],
        tags: ['Reviews'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StoreReviewRequest')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Review created successfully',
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
    public function store(StoreReviewRequest $request)
    {
        $review = $this->reviewService->store($request->validated());
        return response()->json(['data' => new ReviewResource($review)]);
    }

    /**
     * Display the specified resource.
     */
    #[OA\Get(
        path: '/patient/reviews/{review}',
        operationId: 'patientReviewsShow',
        summary: 'Get review details',
        description: 'Retrieve a single review submitted by the authenticated patient.',
        security: [['sanctum' => []]],
        tags: ['Reviews'],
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
    public function show(DoctorReview $review)
    {
        $review->get();
        return response()->json(['data' => new ReviewResource($review)]);
    }

    /**
     * Update the specified resource in storage.
     */
    #[OA\Put(
        path: '/patient/reviews/{review}',
        operationId: 'patientReviewsUpdate',
        summary: 'Update review',
        description: 'Update an existing review. Validated by UpdateReviewRequest.',
        security: [['sanctum' => []]],
        tags: ['Reviews'],
        parameters: [
            new OA\Parameter(name: 'review', in: 'path', required: true, description: 'Review ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateReviewRequest')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Review updated successfully',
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
    public function update(UpdateReviewRequest $request, DoctorReview $review)
    {
        $review = $this->reviewService->update($request->validated());
        return response()->json(['data' => new ReviewResource($review)]);

    }

    /**
     * Remove the specified resource from storage.
     */
    #[OA\Delete(
        path: '/patient/reviews/{review}',
        operationId: 'patientReviewsDestroy',
        summary: 'Delete review',
        description: 'Delete a review submitted by the authenticated patient.',
        security: [['sanctum' => []]],
        tags: ['Reviews'],
        parameters: [
            new OA\Parameter(name: 'review', in: 'path', required: true, description: 'Review ID', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Review deleted successfully'),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthenticated'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound'),
            new OA\Response(response: 422, ref: '#/components/responses/ValidationError'),
            new OA\Response(response: 500, ref: '#/components/responses/ServerError'),
        ]
    )]
    public function destroy(DoctorReview $review)
    {
        $review->delete();
        return response()->noContent();
    }
}
