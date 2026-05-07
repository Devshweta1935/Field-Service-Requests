<?php

namespace Database\Factories;

use App\Models\ServiceRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServiceRequest>
 */
class ServiceRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = $this->faker->randomElement(ServiceRequest::STATUSES);

        return [
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraphs(2, true),
            'customer_name' => $this->faker->name(),
            'customer_phone' => $this->faker->phoneNumber(),
            'address' => $this->faker->address(),
            'status' => $status,
            'assigned_user_id' => 1,
            'resolved_at' => $status === ServiceRequest::STATUS_RESOLVED ? $this->faker->dateTimeBetween('-10 days') : null,
        ];
    }
}
