<?php

use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Test route for API macro
Route::get('/test', function () {
    return response()->json([
        'status' => 'success',
        'code' => Response::HTTP_OK,
        'message' => 'API test successful',
        'data' => ['test' => 'data']
    ], Response::HTTP_OK);
});

// API Version 1 Routes
Route::prefix('v1')->group(function () {
    // Additional user routes (must come before resource routes)
    Route::get('users/active', [UserController::class, 'active']);
    Route::get('users/role/{role}', [UserController::class, 'byRole']);
    Route::patch('users/{user}/status', [UserController::class, 'changeStatus']);
    
    // User resource routes
    Route::apiResource('users', UserController::class);
}); 