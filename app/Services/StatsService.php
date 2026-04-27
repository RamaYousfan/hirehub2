<?php

namespace App\Services;

use App\Models\User;
use App\Models\Project;
use App\Models\Bid;

class StatsService
{
    public function getDashboardStats(): array
    {
        return [
            'users' => User::count(),
            'freelancers' => User::where('role', 'freelancer')->count(),
            'clients' => User::where('role', 'client')->count(),
            'projects' => Project::count(),
            'open_projects' => Project::where('status', 'open')->count(),
            'bids' => Bid::count(),
        ];
    }
}