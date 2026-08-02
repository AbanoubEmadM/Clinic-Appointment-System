<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    // invoke indicates that you only have controller with one function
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
