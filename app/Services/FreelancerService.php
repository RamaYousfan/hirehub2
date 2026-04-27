<?php

namespace App\Services;

use App\Models\User;

class FreelancerService
{
    // 🔥 MAIN LIST (بدل getAvailable / listAvailable / غيره)
    public function getFreelancers(array $filters = [])
    {
        return User::with(['freelancerProfile', 'skills'])
            ->where('role', 'freelancer')
            ->when(isset($filters['availability']), function ($q) use ($filters) {
                $q->whereHas('freelancerProfile', function ($q2) use ($filters) {
                    $q2->where('availability_status', $filters['availability']);
                });
            })
            ->paginate(10);
    }

    // SINGLE FREELANCER
    public function findFreelancer(int $id): User
    {
        return User::with(['freelancerProfile', 'skills', 'city'])
            ->where('role', 'freelancer')
            ->findOrFail($id);
    }
}