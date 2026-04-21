<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Services\ProjectService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    public function index(Request $request, ProjectService $service)
    {
        $projects = $service->getOpenProjectsList($request);
        return ProjectResource::collection($projects);
    }

    public function store(StoreProjectRequest $request, ProjectService $service)
    {
        $project = $service->createNewProject($request->validated());
        return new ProjectResource($project);
    }

    
    public function show(Project $project, ProjectService $service): JsonResponse
    {
        $projectDetails = $service->getProjectDetails($project);
        
        return response()->json([
            'success' => true,
            'data' => new ProjectResource($projectDetails)
        ]);
    }
}
