<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request, Project $project)
    {
        $this->authorize('view', $project);

        $tasks = $project->tasks()
            ->with(['creator', 'assignee', 'tags'])
            ->when($request->tag_id, function ($query) use ($request) {
                $query->whereHas('tags', function ($q) use ($request) {
                    $q->where('tags.id', $request->tag_id);
                });
            })
            ->get();

        return response()->json([
            'message' => 'Tasks listed',
            'data' => $tasks
        ], 200);
    }

    public function store(Request $request, Project $project)
    {
        $this->authorize('create', [Task::class, $project]);

        $validated = $request->validate([
            'task_title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'deadline' => ['required', 'date', 'after:now'],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ]);

        if (!empty($validated['assigned_to'])) {
            $assigneeIsMember = $project->members()
                ->where('users.id', $validated['assigned_to'])
                ->exists();

            if (!$assigneeIsMember && (int) $validated['assigned_to'] !== (int) $project->id_owner) {
                return response()->json([
                    'message' => 'Assigned user is not part of this project'
                ], 422);
            }
        }

        $task = $project->tasks()->create([
            'task_title' => $validated['task_title'],
            'description' => $validated['description'],
            'status' => 'New',
            'deadline' => $validated['deadline'],
            'created_by' => $request->user()->id,
            'assigned_to' => $validated['assigned_to']
                                ??
                                null,
        ]);

        if (!empty($validated['tags'])) {
            $validTagIds = $project->tags()
                ->whereIn('id', $validated['tags'])
                ->pluck('id')
                ->toArray();

            $task->tags()->sync($validTagIds);
        }

        return response()->json([
            'message' => 'Task created',
            'data' => $task->load(['creator', 'assignee', 'tags'])
        ], 201);
    }

    public function show(Project $project, Task $task)
    {
        if ((int) $task->project_id !== (int) $project->id) {
            return response()->json([
                'message' => 'Task does not belong to this project'
            ], 404);
        }

        $this->authorize('view', $task);

        return response()->json([
            'message' => 'Task found',
            'data' => $task->load(['creator', 'assignee', 'tags'])
        ], 200);
    }

    public function update(Request $request, Project $project, Task $task)
    {
        if ((int) $task->project_id !== (int) $project->id) {
            return response()->json([
                'message' => 'Task does not belong to this project'
            ], 404);
        }

        $this->authorize('update', $task);

        $validated = $request->validate([
            'task_title' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string'],
            'status' => ['sometimes', 'string', 'in:New,In Progress,Completed'],
            'deadline' => ['sometimes', 'date'],
            'assigned_to' => ['sometimes', 'nullable', 'integer', 'exists:users,id'],
            'tags' => ['sometimes', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ]);

        if (array_key_exists('assigned_to', $validated)) {
            $this->authorize('assign', $task);

            if (!is_null($validated['assigned_to'])) {
                $assigneeIsMember = $project->members()
                    ->where('users.id', $validated['assigned_to'])
                    ->exists();

                if (!$assigneeIsMember && (int) $validated['assigned_to'] !== (int) $project->id_owner) {
                    return response()->json([
                        'message' => 'Assigned user is not part of this project'
                    ], 422);
                }
            }
        }

        $task->update(collect($validated)->except('tags')->toArray());

        if ($request->has('tags')) {
            $validTagIds = $project->tags()
                ->whereIn('id', $validated['tags'] ?? [])
                ->pluck('id')
                ->toArray();

            $task->tags()->sync($validTagIds);
        }

        return response()->json([
            'message' => 'Task updated',
            'data' => $task->load(['creator', 'assignee', 'tags'])
        ], 200);
    }

    public function destroy(Project $project, Task $task)
    {
        if ((int) $task->project_id !== (int) $project->id) {
            return response()->json([
                'message' => 'Task does not belong to this project'
            ], 404);
        }

        $this->authorize('delete', $task);

        $task->delete();

        return response()->json([
            'message' => 'Task deleted'
        ], 200);
    }
}
