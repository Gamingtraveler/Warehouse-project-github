<?php

namespace Database\Seeders;

use App\Models\Items;
use App\Models\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\Supplier::factory()->count(50)->create();
        \App\Models\Items::factory()->count(20)->create();

    }
}
