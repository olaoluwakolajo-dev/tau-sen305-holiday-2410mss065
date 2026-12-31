<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    // Register a new user and return a JWT token.
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        $token = auth('api')->login($user);

        return response()->json([
            'message' => 'Registration successful.',
            'user' => new UserResource($user),
            ...$this->tokenResponse($token),
        ], 201);
    }

    // Authenticate a user and return a JWT token.
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $token = auth('api')->attempt($credentials);

        if (!$token) {
            return response()->json([
                'message' => 'Invalid email or password.',
            ], 401);
        }

        return response()->json([
            'message' => 'Login successful.',
            'user' => new UserResource(auth('api')->user()),
            ...$this->tokenResponse($token),
        ]);
    }

    // Return the currently authenticated user.
    public function me(): UserResource
    {
        return new UserResource(auth('api')->user());
    }

    // Refresh the current JWT token.
    public function refresh(): JsonResponse
    {
        $token = auth('api')->refresh();

        return response()->json([
            'message' => 'Token refreshed successfully.',
            ...$this->tokenResponse($token),
        ]);
    }

    // Logout and invalidate the current JWT token.
    public function logout(): JsonResponse
    {
        auth('api')->logout();

        return response()->json([
            'message' => 'Successfully logged out.',
        ]);
    }

    // Format the JWT token response.
    private function tokenResponse(string $token): array
    {
        return [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
        ];
    }
}