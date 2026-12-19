<?php

namespace Database\Factories;

use App\Models\Medicine;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Medicine>
 */
class MedicineFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'manufacturer_id' => \App\Models\Manufacturer::factory(),
        'name' => mb_convert_case(fake()->unique()->words(rand(2, 3), true), MB_CASE_TITLE, 'UTF-8'),
        'description' => fake()->optional()->realText(120),
        'form' => fake()->randomElement(['таблетки', 'капсулы', 'сироп', 'мазь', 'раствор', 'гранулы', 'спрей']),
        'dosage_mg' => fake()->randomElement([10, 25, 40, 50, 75, 100, 200, 250, 500, 875, 1000]),
        'price' => fake()->randomFloat(2, 350, 15000),
        'by_prescription' => fake()->boolean(30),
    ];
}
}
