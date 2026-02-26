<?php

namespace Database\Seeders;

use App\Models\Colocation;
use Illuminate\Database\Seeder;

class ColocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $colocations = [
            [
                'name' => 'Sunset Apartment',
                'status' => 'ACTIVE',
            ],
            [
                'name' => 'Downtown House',
                'status' => 'ACTIVE',
            ],
            [
                'name' => 'Beach House',
                'status' => 'CLOSED',
            ],
        ];

        foreach ($colocations as $colocation) {
            Colocation::create($colocation);
        }
    }
}
