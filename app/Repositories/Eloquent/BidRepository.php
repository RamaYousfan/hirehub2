<?php

namespace App\Repositories\Eloquent;

use App\Models\Bid;
use App\Repositories\Interfaces\BidRepositoryInterface;
use Illuminate\Support\Collection;

class BidRepository implements BidRepositoryInterface
{
    public function create(array $data): Bid
    {
        return Bid::create($data);
    }

    public function find(int $id): Bid
    {
        return Bid::with(['freelancer', 'project'])->findOrFail($id);
    }

    public function getByProject(int $projectId): Collection
    {
        return Bid::with('freelancer')
            ->where('project_id', $projectId)
            ->get();
    }

    public function accept(Bid $bid): Bid
    {
        $bid->update(['status' => 'accepted']);

        // reject others
        Bid::where('project_id', $bid->project_id)
            ->where('id', '!=', $bid->id)
            ->update(['status' => 'rejected']);

        return $bid;
    }

    public function reject(Bid $bid): Bid
    {
        $bid->update(['status' => 'rejected']);
        return $bid;
    }
}