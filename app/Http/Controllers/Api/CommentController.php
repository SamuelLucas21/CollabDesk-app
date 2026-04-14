<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Project $project, Task $task)
    {
        abort_if((int) $task->project_id !== (int) $project->id, 404);

        $this->authorize('view', $task);

        $comments = $task->comments()
            ->with(['user'])
                ->latest()
                    ->get();

        return response()->json([
            'message' => 'Comments listed',
            'data' => $comments,
        ], 200);
    }

    public function store(Request $request, Project $project, Task $task)
    {
        abort_if((int) $task->project_id !== (int) $project->id, 404);

        $this->authorize('create', $task);

        $validated = $request->validate([
            'description_comment' => ['required', 'string', 'max:2000'],
        ]);

        $comment = $task->comments()->create([
            'id_users' => $request->user()->id,
            'description_comment' => $validated['description_comment'],
        ]);

        return response()->json([
            'message' => 'Comment created',
            'data' => $comment->load('user'),
        ], 201);
    }

    public function show(Project $project, Task $task, Comment $comment)
    {
        abort_if((int) $task->project_id !== (int) $project->id, 404);
        abort_if((int) $comment->id_tasks !== (int) $task->id, 404);

        $this->authorize('view', $comment);

        return response()->json([
            'data' => $comment->load(['user', 'task']),
        ], 200);
    }

    public function update(Request $request, Project $project, Task $task, Comment $comment)
    {
        abort_if((int) $task->project_id !== (int) $project->id, 404);
        abort_if((int) $comment->id_tasks !== (int) $task->id, 404);

        $this->authorize('update', $comment);

        $validated = $request->validate([
            'description_comment' => ['required', 'string', 'max:2000'],
        ]);

        $comment->update([
            'description_comment' => $validated['description_comment'],
        ]);

        return response()->json([
            'message' => 'Comment updated',
            'data' => $comment->load('user'),
        ], 200);
    }

    public function destroy(Project $project, Task $task, Comment $comment)
    {
        abort_if((int) $task->project_id !== (int) $project->id, 404);
        abort_if((int) $comment->id_tasks !== (int) $task->id, 404);

        $this->authorize('delete', $comment);

        $comment->delete();

        return response()->json([
            'message' => 'Comment deleted',
        ], 200);
    }
}
