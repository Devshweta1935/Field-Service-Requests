<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateServiceRequestStatusRequest;
use App\Http\Resources\ServiceRequestResource;
use App\Models\ServiceRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;

class ServiceRequestController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $status = $request->query('status');
        if ($status !== null && ! in_array($status, ServiceRequest::STATUSES, true)) {
            return response()->json([
                'message' => 'Invalid status filter.',
                'errors' => [
                    'status' => ['The selected status is invalid.'],
                ],
            ], 422);
        }

        $query = ServiceRequest::query()
            ->where('assigned_user_id', $user->id)
            ->with('assignedUser')
            ->orderByDesc('updated_at');

        if ($status !== null) {
            $query->where('status', $status);
        }

        return response()->json([
            'data' => ServiceRequestResource::collection($query->get()),
        ]);
    }

    public function show(Request $request, ServiceRequest $serviceRequest): JsonResponse
    {
        Gate::authorize('view', $serviceRequest);

        $serviceRequest->load(['assignedUser', 'progressNotes.user']);

        return response()->json([
            'data' => new ServiceRequestResource($serviceRequest),
        ]);
    }

    public function updateStatus(
        UpdateServiceRequestStatusRequest $request,
        ServiceRequest $serviceRequest
    ): JsonResponse {
        $data = $request->validated();

        $serviceRequest->status = $data['status'];

        if ($serviceRequest->status === ServiceRequest::STATUS_RESOLVED) {
            $serviceRequest->resolved_at = $serviceRequest->resolved_at ?? Carbon::now();
        } else {
            $serviceRequest->resolved_at = null;
        }

        $serviceRequest->save();
        $serviceRequest->load(['assignedUser', 'progressNotes.user']);

        return response()->json([
            'data' => new ServiceRequestResource($serviceRequest),
        ]);
    }
}
