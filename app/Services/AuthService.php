<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function register(array $data): User
    {
        return User::create([
            'first_name' => $data['first_name'] ?? null,
            'last_name'  => $data['last_name'] ?? null,
            'email'      => $data['email'],
            'password'   => Hash::make($data['password']),
            'role'       => $data['role'] ?? 'client',
        ]);
    }

    public function login(array $credentials): string|bool
    {
        if (!Auth::attempt($credentials)) {
            return false;
        }

        return Auth::user()->createToken('api-token')->plainTextToken;
    }

    public function logout(): void
    {
        Auth::user()?->currentAccessToken()?->delete();
    }
}