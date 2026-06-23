<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TinyHouse>
 */
class TinyHouseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => 'A ' . fake()->colorName() . ' Tiny House in ' . fake()->city(),
            'description' => fake()->paragraph(3),
            'price_per_night' => fake()->randomFloat(2, 50, 300),
            'location' => fake()->address(),
            'capacity' => fake()->numberBetween(1, 6),
            'is_active' => true,
        ];
    }
}
