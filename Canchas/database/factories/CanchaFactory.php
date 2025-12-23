<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cancha>
 */
class CanchaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => 'Cancha ' . fake()->numberBetween(1, 10),
            'ubicacion' => fake()->address(),
            'drenaje' => fake()->boolean(60),
            'activo' => fake()->boolean(90),
        ];
    }
}

