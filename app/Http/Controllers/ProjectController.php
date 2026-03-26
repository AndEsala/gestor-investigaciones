<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use App\Services\ProjectService;

class ProjectController extends Controller
{
    public function __construct(
        protected ProjectService $projectService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = $this->projectService->getAllProjects();
        return response()->json($projects, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateProjectRequest $request) 
    {
        $data = $request->validated();
        $project = $this->projectService->createProject($data);
        return response()->json($project, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $project = $this->projectService->getProjectById($id);

        if (!$project) {
            return response()->json([
                'message' => 'El proyecto no fue encontrado.'
            ], 404);
        }

        return response()->json($project, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectRequest $request, $id)
    {
        $data = $request->validated();
        $project = $this->projectService->updateProject($id, $data);

        if (!$project) {
            return response()->json([
                'message' => 'El proyecto no fue encontrado.'
            ], 404);
        }
        return response()->json($project, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $deleted = $this->projectService->deleteProject($id);

        if (!$deleted) {
            return response()->json(['message' => 'El proyecto no fue encontrado.'], 404);
        }

        return response()->json(null, 204);
    }
}
