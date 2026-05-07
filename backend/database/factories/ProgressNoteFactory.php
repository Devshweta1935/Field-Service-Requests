<?php

namespace Database\Factories;

use App\Models\ProgressNote;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProgressNote>
 */
class ProgressNoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'service_request_id' => 1,
            'user_id' => 1,
            'note' => $this->faker->sentence(12),
        ];
    }
}
