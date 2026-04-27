<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Services\ProjectService;
use App\Http\Resources\ProjectResource;
use App\Models\Project;

class ProjectController extends Controller
{
    public function __construct(private ProjectService $service) {}

    public function index()
    {
        $projects = $this->service->getOpenProjects();

        return ProjectResource::collection($projects);
    }

    public function store(StoreProjectRequest $request)
    {
        $project = $this->service->createProject($request->validated());

        return new ProjectResource($project);
    }

    public function show(Project $project)
    {
        return new ProjectResource(
            $this->service->findProject($project->id)
        );
    }

    public function update(UpdateProjectRequest $request, Project $project)
    {
        $updated = $this->service->updateProject(
            $project,
            $request->validated()
        );

        return new ProjectResource($updated);
    }
}