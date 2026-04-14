<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\ProjectMemberController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\TagController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FileController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::apiResource('projects', ProjectController::class);
    Route::post('projects/{project}/members', [ProjectMemberController::class, 'store']);
    Route::apiResource('projects.tags', TagController::class)->shallow();
    Route::apiResource('projects.tasks', TaskController::class);
    Route::apiResource('projects.tasks.comments', CommentController::class);

});


Route::post('/upload', [FileController::class, 'store'])
        ->name('file.upload');