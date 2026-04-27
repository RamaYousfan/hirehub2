<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\StatsService;

class StatsController extends Controller
{
    public function __construct(private StatsService $service) {}

    public function index()
    {
        return response()->json(
            $this->service->getDashboardStats()
        );
    }
}