<?php

namespace App\Repositories\Eloquent;

use App\Models\Project;
use App\Repositories\Interfaces\ProjectRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProjectRepository implements ProjectRepositoryInterface
{
    public function allOpen(): LengthAwarePaginator
    {
        return Project::with(['client', 'tags'])
            ->where('status', 'open')
            ->latest()
            ->paginate(10);
    }

    public function find(int $id): Project
    {
        return Project::with([
            'client',
            'bids.freelancer',
            'attachments',
            'reviews'
        ])->findOrFail($id);
    }

    public function create(array $data): Project
    {
        return Project::create($data);
    }

    public function update(Project $project, array $data): Project
    {
        $project->update($data);
        return $project->fresh();
    }
}