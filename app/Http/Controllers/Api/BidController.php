<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Bid\StoreBidRequest;
use App\Models\Bid;
use App\Services\BidService;
use App\Http\Resources\BidResource;

class BidController extends Controller
{
    public function __construct(private BidService $service) {}

    public function store(StoreBidRequest $request)
    {
        $bid = $this->service->createBid($request->validated());

        return new BidResource($bid);
    }

    public function show(Bid $bid)
    {
        return new BidResource(
            $this->service->findBid($bid->id)
        );
    }
}