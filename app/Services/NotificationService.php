<?php

namespace App\Services;

use App\Models\User;

class NotificationService
{
    public function send(User $user, string $message, array $data = []): void
    {
        $user->notifications()->create([
            'message' => $message,
            'data' => $data,
        ]);
    }
}