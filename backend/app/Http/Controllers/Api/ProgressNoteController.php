<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProgressNoteRequest;
use App\Http\Resources\ServiceRequestResource;
use App\Models\ProgressNote;
use App\Models\ServiceRequest;
use Illuminate\Http\JsonResponse;

class ProgressNoteController extends Controller
{
    public function store(StoreProgressNoteRequest $request, ServiceRequest $serviceRequest): JsonResponse
    {
        $data = $request->validated();

        ProgressNote::query()->create([
            'service_request_id' => $serviceRequest->id,
            'user_id' => $request->user()->id,
            'note' => $data['note'],
        ]);

        $serviceRequest->load(['assignedUser', 'progressNotes.user']);

        return response()->json([
            'data' => new ServiceRequestResource($serviceRequest),
        ], 201);
    }
}
