<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Project::class);

        $user = $request->user();

        $ownedProjects = Project::with(['owner', 'members'])
            ->where('id_owner', $user->id)
            ->get();

        $memberProjects = $user->projects()
            ->with(['owner', 'members'])
            ->get();

        $projects = $ownedProjects
            ->merge($memberProjects)
            ->unique('id')
            ->values();

        return response()->json([
            'message' => 'Projects listed',
            'data' => $projects
        ], 200);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Project::class);

        $validated = $request->validate([
            'project_title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ]);

        $project = Project::create([
            'project_title' => $validated['project_title'],
            'description' => $validated['description'],
            'id_owner' => $request->user()->id,
        ]);

        return response()->json([
            'message' => 'Project created',
            'data' => $project
        ], 201);
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);

        return response()->json([
            'message' => 'Project found',
            'data' => $project->load(['owner', 'members'])
        ], 200);
    }

    public function update(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'project_title' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string'],
        ]);

        $project->update($validated);

        return response()->json([
            'message' => 'Project updated',
            'data' => $project
        ], 200);
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);

        $project->delete();

        return response()->json([
            'message' => 'Project deleted'
        ], 200);
    }
}
