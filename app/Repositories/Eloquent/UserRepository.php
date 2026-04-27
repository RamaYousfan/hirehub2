<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class UserRepository implements UserRepositoryInterface
{
    public function find(int $id): User
    {
        return User::with(['freelancerProfile', 'skills', 'city'])
            ->findOrFail($id);
    }

    public function create(array $data): User
    {
        return User::create($data);
    }

    public function freelancers(): LengthAwarePaginator
    {
        return User::with(['freelancerProfile', 'skills'])
            ->where('role', 'freelancer')
            ->whereHas('freelancerProfile', function ($q) {
                $q->where('availability_status', 'available');
            })
            ->latest()
            ->paginate(10);
    }
}