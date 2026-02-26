<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Groceries'],
            ['name' => 'Rent'],
            ['name' => 'Utilities'],
            ['name' => 'Internet'],
            ['name' => 'Entertainment'],
            ['name' => 'Transportation'],
            ['name' => 'Healthcare'],
            ['name' => 'Insurance'],
            ['name' => 'Other'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
