<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Bid;

class BidPolicy
{
    public function create(User $user): bool
    {
        return $user->role === 'freelancer';
    }

    public function accept(User $user, Bid $bid): bool
    {
        return $user->id === $bid->project->client_id;
    }

    public function view(User $user, Bid $bid): bool
    {
        return $user->id === $bid->freelancer_id
            || $user->id === $bid->project->client_id;
    }
}