<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Fruit;

class FruitSeeder extends Seeder
{
    public function run(): void
    {
        Fruit::factory()->count(10)->create();
    }
}
