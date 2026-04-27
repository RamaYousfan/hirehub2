<?php

namespace App\Services;

use App\Models\Bid;
use App\Models\Project;

class BidService
{
    public function createBid(array $data): Bid
    {
        return Bid::create($data);
    }

    public function acceptBid(Bid $bid): Bid
    {
        $bid->update(['status' => 'accepted']);

        // reject others
        Bid::where('project_id', $bid->project_id)
            ->where('id', '!=', $bid->id)
            ->update(['status' => 'rejected']);

        return $bid;
    }

    public function rejectBid(Bid $bid): Bid
    {
        $bid->update(['status' => 'rejected']);
        return $bid;
    }

    public function getProjectBids(int $projectId)
    {
        return Bid::with('freelancer')
            ->where('project_id', $projectId)
            ->get();
    }

    public function findBid(int $id): Bid
    {
        return Bid::with(['freelancer', 'project'])->findOrFail($id);
    }
}