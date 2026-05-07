<?php

namespace Tests\Feature;

use App\Models\ProgressNote;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ServiceRequestApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_only_view_assigned_service_requests(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        ServiceRequest::factory()->count(2)->create(['assigned_user_id' => $userA->id]);
        $other = ServiceRequest::factory()->create(['assigned_user_id' => $userB->id]);

        Sanctum::actingAs($userA);

        $this->getJson('/api/service-requests')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $this->getJson("/api/service-requests/{$other->id}")
            ->assertForbidden();
    }

    public function test_status_update_validates_allowed_values(): void
    {
        $user = User::factory()->create();
        $request = ServiceRequest::factory()->create(['assigned_user_id' => $user->id]);

        Sanctum::actingAs($user);

        $this->patchJson("/api/service-requests/{$request->id}/status", [
            'status' => 'bad_status',
        ])->assertStatus(422);
    }

    public function test_user_can_add_progress_note_to_assigned_request(): void
    {
        $user = User::factory()->create();
        $request = ServiceRequest::factory()->create(['assigned_user_id' => $user->id]);

        Sanctum::actingAs($user);

        $this->postJson("/api/service-requests/{$request->id}/notes", [
            'note' => 'Arrived on-site, started diagnostics.',
        ])->assertCreated();

        $this->assertDatabaseHas(ProgressNote::class, [
            'service_request_id' => $request->id,
            'user_id' => $user->id,
        ]);
    }
}
