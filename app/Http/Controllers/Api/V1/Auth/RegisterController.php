<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use OpenApi\Attributes as OA;

class RegisterController extends Controller
{
    // invoke indicates that you only have controller with one function
    #[OA\Post(
        path: '/auth/register',
        operationId: 'authRegister',
        summary: 'Register',
        description: 'Register a new user account. Creates the user and returns the authenticated user payload.',
        security: [],
        tags: ['Authentication'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/RegisterRequest')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'User registered successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 10),
                        new OA\Property(property: 'first_name', type: 'string', example: 'John'),
                        new OA\Property(property: 'last_name', type: 'string', example: 'Smith'),
                        new OA\Property(property: 'phone_number', type: 'string', example: '+201234567890'),
                        new OA\Property(property: 'email', type: 'string', example: 'john.smith@example.com'),
                        new OA\Property(
                            property: 'role',
                            type: 'string',
                            enum: ['admin', 'doctor', 'patient', 'receptionist'],
                            example: 'patient'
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
    public function __invoke(RegisterRequest $request)
    {
        // Validate the input
        $validated = $request->validated();
        //Create the user in DB
        $user = User::create($validated);
        // Log user in
        Auth::login($user);
        return response()->json(Auth::user());
    }
}
