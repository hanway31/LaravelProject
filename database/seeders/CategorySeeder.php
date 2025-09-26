<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create(['name' => 'Electronics', 'description' => 'Gadgets and devices']);
        Category::create(['name' => 'Clothing', 'description' => 'Apparel and accessories']);
    }
}
