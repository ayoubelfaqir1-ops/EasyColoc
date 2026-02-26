<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\User;
use App\Models\Colocation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'colocation_id' => Colocation::factory(),
            'amount' => fake()->randomFloat(5, 1000),
            'payment_type' => fake()->randomElement(['CASH', 'BANK_TRANSFER', 'DIGITAL']),
            'status' => fake()->randomElement(['PENDING', 'COMPLETED', 'FAILED']),
            'description' => fake()->sentence(),
            'payment_date' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
