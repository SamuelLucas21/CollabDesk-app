<?php

namespace App\Http\Controllers;

use App\Models\File;
use Illuminate\Http\Request;

class FileController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            '_file_' => 'required|file|mimes:jpg,png,pdf,doc,xml|max:2048',
        ]);

        if ($request->hasFile('_file_')) {
            $file = $request->file('_file_');
            $path = $file->store('uploads', 'public');

            $arquivoCriado = File::create([
                'name' => $file->getClientOriginalName(),
                'path_complete' => $path,
            ]);

            return response()->json([
                'success' => 'File sent',
                'data' => $arquivoCriado
            ], 201);
        }
    }

}
