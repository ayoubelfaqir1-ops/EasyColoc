<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\User;
use App\Models\Colocation;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::take(3)->pluck('id');
        $colocations = Colocation::take(2)->pluck('id');
        $categories = Category::take(5)->pluck('id');

        foreach ($users as $userId) {
            foreach ($colocations as $colocationId) {
                foreach ($categories as $categoryId) {
                    Expense::create([
                        'user_id' => $userId,
                        'colocation_id' => $colocationId,
                        'categorie_id' => $categoryId,
                        'amount' => rand(10.50, 500.00),
                        'description' => fake()->sentence(),
                        'date' => fake()->dateTimeBetween('-3 months', 'now'),
                        'paid' => fake()->boolean(),
                    ]);
                }
            }
        }
    }
}
