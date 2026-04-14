<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index(Project $project)
    {
        $tags = $project->tags()->get();

        return response()->json([
            'message' => 'Tags listed',
            'data' => $tags
        ], 200);
    }

    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255']
        ]);

        $tag = $project->tags()->create([
            'name' => $validated['name']
        ]);

        return response()->json([
            'message' => 'Tag created',
            'data' => $tag
            ], 201);
        }
    }
