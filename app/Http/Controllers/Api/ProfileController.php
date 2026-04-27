<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Services\ProfileService;

class ProfileController extends Controller
{
    public function __construct(private ProfileService $service) {}

    public function update(UpdateProfileRequest $request)
    {
        $this->service->updateProfile(
            auth()->user(),
            $request->validated()
        );

        return response()->json([
            'message' => 'Profile updated successfully'
        ]);
    }
}