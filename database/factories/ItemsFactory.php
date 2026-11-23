<?php

namespace Database\Factories;

use App\Models\Items;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Items>
 */
class ItemsFactory extends Factory
{   
    protected $model = Items::class;

    public function definition(): array
{
    return [
        'item_name' => fake()->words(2, true),
        'supplier_id' => Supplier::inRandomOrder()->value('id') ?? Supplier::factory(),
        'quantity' => fake()->numberBetween(1, 100),
        'entry_date' => fake()->date(),
        'expiration_date' => fake()->optional()->date(),
    ];
}
}