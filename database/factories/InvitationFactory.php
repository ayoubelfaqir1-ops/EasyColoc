<?php

namespace Database\Factories;

use App\Models\Invitation;
use App\Models\Colocation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Invitation>
 */
class InvitationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'colocation_id' => Colocation::factory(),
            'email' => fake()->safeEmail(),
            'token' => fake()->sha256(),
            'status' => fake()->randomElement(['PENDING', 'ACCEPTED', 'REJECTED', 'EXPIRED']),
            'sent_at' => fake()->dateTimeBetween('-1 month', 'now'),
            'responded_at' => fake()->optional()->dateTimeBetween('-1 month', 'now'),
        ];
    }
}
