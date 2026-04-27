<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\AuthService;

class AuthController extends Controller
{
    public function __construct(private AuthService $service) {}

    public function register(Request $request)
    {
        $user = $this->service->register($request->all());

        return response()->json([
            'message' => 'User registered successfully',
            'user' => $user
        ]);
    }

    public function login(Request $request)
    {
        $token = $this->service->login(
            $request->only('email', 'password')
        );

        if (!$token) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }

        return response()->json([
            'token' => $token
        ]);
    }

    public function logout()
    {
        $this->service->logout();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}