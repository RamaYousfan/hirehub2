<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Project;
use Symfony\Component\HttpFoundation\Response;

class EnsureProjectOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        $projectId = $request->route('project');

        $project = Project::findOrFail($projectId);

        if ($project->client_id !== $request->user()->id) {
            return response()->json([
                'message' => 'You are not the owner of this project.'
            ], 403);
        }

        return $next($request);
    }
}