<?php

namespace App\Repositories\Interfaces;

use App\Models\Bid;
use Illuminate\Support\Collection;

interface BidRepositoryInterface
{
    public function create(array $data): Bid;

    public function find(int $id): Bid;

    public function getByProject(int $projectId): Collection;

    public function accept(Bid $bid): Bid;

    public function reject(Bid $bid): Bid;
}