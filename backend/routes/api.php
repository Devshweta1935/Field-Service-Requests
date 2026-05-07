<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProgressNoteController;
use App\Http\Controllers\Api\ServiceRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json(['ok' => true]));

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('/service-requests', [ServiceRequestController::class, 'index']);
    Route::get('/service-requests/{serviceRequest}', [ServiceRequestController::class, 'show']);
    Route::patch('/service-requests/{serviceRequest}/status', [ServiceRequestController::class, 'updateStatus']);
    Route::post('/service-requests/{serviceRequest}/notes', [ProgressNoteController::class, 'store']);
});

