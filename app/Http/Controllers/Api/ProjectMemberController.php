<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use App\Notifications\ProjectMemberAddedNotification;
use Illuminate\Http\Request;

class ProjectMemberController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $this->authorize('manageMembers', $project);

        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
            'role' => 'required|in:member,guest',
            'function' => 'nullable|string|max:50',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if ((int) $user->id === (int) $project->id_owner) {
            return response()->json([
                'message' => 'The project owner is already part of the project.'
            ], 422);
        }

        $alreadyMember = $project->members()
            ->where('users.id', $user->id)
            ->exists();

        if ($alreadyMember) {
            return response()->json([
                'message' => 'User already in project.'
            ], 422);
        }

        $project->members()->attach($user->id, [
            'role' => $validated['role'],
            'function' => $validated['function'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $user->notify(new ProjectMemberAddedNotification($project));

        return response()->json([
            'message' => 'Member added successfully.',
            'data' => [
                'project_title' => $project->project_title,
                'user_name' => $user->name,
                'email' => $user->email,
                'role' => $validated['role'],
                'function' => $validated['function'] ?? null,
            ]
        ], 201);
    }
}
