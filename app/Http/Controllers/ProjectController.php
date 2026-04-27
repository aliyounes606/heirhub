<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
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

    public function update(UpdateProjectRequest $request, Project $project, ProjectService $service): JsonResponse
    {
        $project = $service->updateProject($project, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث المشروع بنجاح',
            'data' => new ProjectResource($project)
        ]);
    }

    public function destroy(Project $project, ProjectService $service): JsonResponse
    {
        abort_unless($project->client_id === auth()->id(), 403, 'ليس لديك صلاحية لحذف هذا المشروع.');
        abort_unless($project->status->isOpenForEdit(), 403, 'لا يمكن حذف مشروع قيد التنفيذ أو مغلق.');

        $service->deleteProject($project);

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المشروع بنجاح'
        ]);
    }
}
