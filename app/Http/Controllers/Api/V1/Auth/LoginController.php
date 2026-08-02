<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use OpenApi\Attributes as OA;

class LoginController extends Controller
{
    /**
     * @throws ValidationException
     */
    #[OA\Post(
        path: '/auth/login',
        operationId: 'authLogin',
        summary: 'Login',
        description: 'Authenticate a user with email and password and return a Sanctum personal access token. Rate-limited to 5 attempts per minute.',
        security: [],
        tags: ['Authentication'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/LoginRequest')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Authenticated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'user',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'first_name', type: 'string', example: 'Jane'),
                                new OA\Property(property: 'last_name', type: 'string', example: 'Doe'),
                                new OA\Property(property: 'email', type: 'string', example: 'jane.doe@clinic.com'),
                                new OA\Property(
                                    property: 'role',
                                    type: 'string',
                                    enum: ['admin', 'doctor', 'patient', 'receptionist'],
                                    example: 'admin'
                                ),
                                new OA\Property(property: 'phone_number', type: 'string', example: '+201111111111'),
                                new OA\Property(property: 'is_active', type: 'boolean', example: true),
                            ],
                            type: 'object'
                        ),
                        new OA\Property(
                            property: 'token',
                            type: 'string',
                            example: '1|aBcDeFgHiJkLmNoPqRsTuVwXyZ'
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
    public function __invoke(LoginRequest $request)
    {
        // Check user in DB
        $request->authenticate();

        // Save user info
        $user = Auth::user();
        $user->update(['last_login_at' => \Carbon\Carbon::now()]);
        // create token
        $token = $user->createToken('main')->plainTextToken;
        return response()->json(['user' => $user,'token' => $token]);
    }
}
