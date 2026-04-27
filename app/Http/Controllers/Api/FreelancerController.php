<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\FreelancerService;
use App\Http\Resources\FreelancerResource;
use Illuminate\Http\Request;

class FreelancerController extends Controller
{
    public function __construct(private FreelancerService $service) {}

    public function index(Request $request)
    {
        $freelancers = $this->service->getFreelancers(
            $request->only(['availability'])
        );

        return FreelancerResource::collection($freelancers);
    }

    public function show(int $id)
    {
        $freelancer = $this->service->findFreelancer($id);

        return new FreelancerResource($freelancer);
    }
}