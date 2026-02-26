<?php

namespace Database\Factories;

use App\Models\Expense;
use App\Models\User;
use App\Models\Colocation;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Expense>
 */
class ExpenseFactory extends Factory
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
            'categorie_id' => Category::factory(),
            'amount' => fake()->randomFloat(10, 500),
            'description' => fake()->sentence(),
            'date' => fake()->dateTimeBetween('-1 year', 'now'),
            'paid' => fake()->boolean(70), // 70% chance of being paid
        ];
    }
}
