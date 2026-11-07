<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(UserRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are invalid'],
            ]);
        }

        $response = [
            'user' => $user,
            'token' => $user->createToken($request->email)->plainTextToken,
        ];

         return $response;;
    }

    public function logout(Request $request)
    {
        // Delete the current user's all tokens
        $request->user()->tokens()->delete();

        // Delete the current user's current token
        //$request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully'], 200);

    }

}
