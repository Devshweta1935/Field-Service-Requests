<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\ProgressNoteResource;

class ServiceRequestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'customerName' => $this->customer_name,
            'customerPhone' => $this->customer_phone,
            'address' => $this->address,
            'status' => $this->status,
            'assignedUser' => [
                'id' => $this->assigned_user_id,
                'name' => $this->assignedUser?->name,
            ],
            'createdAt' => $this->created_at?->toISOString(),
            'updatedAt' => $this->updated_at?->toISOString(),
            'resolvedAt' => $this->resolved_at?->toISOString(),
            'latestNotes' => ProgressNoteResource::collection($this->whenLoaded('progressNotes')),
        ];
    }
}
