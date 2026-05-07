<?php

namespace Database\Seeders;

use App\Models\ProgressNote;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $fieldUserA = User::factory()->create([
            'name' => 'Field User A',
            'email' => 'field.a@example.com',
            'password' => Hash::make('password'),
        ]);

        $fieldUserB = User::factory()->create([
            'name' => 'Field User B',
            'email' => 'field.b@example.com',
            'password' => Hash::make('password'),
        ]);

        $requestsA = ServiceRequest::factory()
            ->count(6)
            ->create(['assigned_user_id' => $fieldUserA->id]);

        $requestsB = ServiceRequest::factory()
            ->count(4)
            ->create(['assigned_user_id' => $fieldUserB->id]);

        foreach ($requestsA->take(3) as $request) {
            ProgressNote::factory()->count(2)->create([
                'service_request_id' => $request->id,
                'user_id' => $fieldUserA->id,
            ]);
        }

        foreach ($requestsB->take(2) as $request) {
            ProgressNote::factory()->count(1)->create([
                'service_request_id' => $request->id,
                'user_id' => $fieldUserB->id,
            ]);
        }
    }
}
