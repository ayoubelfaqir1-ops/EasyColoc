<?php

namespace Database\Seeders;

use App\Models\Payment;
use App\Models\User;
use App\Models\Colocation;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::take(3)->pluck('id');
        $colocations = Colocation::take(2)->pluck('id');

        foreach ($users as $userId) {
            foreach ($colocations as $colocationId) {
                // Create 1-3 payments per user per colocation
                for ($i = 0; $i < rand(1, 3); $i++) {
                    Payment::create([
                        'user_id' => $userId,
                        'colocation_id' => $colocationId,
                        'amount' => rand(20.00, 200.00),
                        'payment_type' => fake()->randomElement(['CASH', 'BANK_TRANSFER', 'DIGITAL']),
                        'status' => fake()->randomElement(['PENDING', 'COMPLETED']),
                        'description' => fake()->sentence(),
                        'payment_date' => fake()->dateTimeBetween('-2 months', 'now'),
                    ]);
                }
            }
        }
    }
}
