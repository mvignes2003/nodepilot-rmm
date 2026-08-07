<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AgentApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// NodePilot Agent Endpoints
Route::post('/agent/register', [AgentApiController::class, 'register']);
Route::post('/agent/heartbeat', [AgentApiController::class, 'heartbeat']);
Route::get('/agent/commands', [AgentApiController::class, 'commands']);
Route::post('/agent/commands/{id}/result', [AgentApiController::class, 'result']);
