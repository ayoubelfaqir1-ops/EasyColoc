<?php

namespace Database\Seeders;

use App\Models\Invitation;
use App\Models\Colocation;
use Illuminate\Database\Seeder;

class InvitationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $colocations = Colocation::all()->pluck('id');

        foreach ($colocations as $colocationId) {
            // Create 2-3 pending invitations per colocation
            for ($i = 0; $i < rand(2, 3); $i++) {
                Invitation::create([
                    'colocation_id' => $colocationId,
                    'email' => fake()->safeEmail(),
                    'token' => fake()->sha256(),
                    'status' => 'PENDING',
                    'responded_at' => null,
                    'created_at' => fake()->dateTimeBetween('-1 week', 'now'),
                    'updated_at' => fake()->dateTimeBetween('-1 week', 'now'),
                ]);
            }
        }
    }
}
