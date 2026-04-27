<?php

namespace App\Services;

use App\Models\Project;

class ProjectService
{
    // GET ALL OPEN PROJECTS
    public function getOpenProjects()
    {
        return Project::with(['client', 'tags', 'bids'])
            ->where('status', 'open')
            ->latest()
            ->paginate(10);
    }

    // FIND SINGLE PROJECT
    public function findProject(int $id): Project
    {
        return Project::with([
            'client',
            'bids.freelancer',
            'attachments',
            'reviews'
        ])->findOrFail($id);
    }

    // CREATE
    public function createProject(array $data): Project
    {
        return Project::create($data);
    }

    // UPDATE
    public function updateProject(Project $project, array $data): Project
    {
        $project->update($data);
        return $project->fresh();
    }

    // CHANGE STATUS
    public function changeStatus(Project $project, string $status): Project
    {
        $project->update(['status' => $status]);
        return $project;
    }
}