<?php

namespace Database\Factories;

use App\Models\Reclamo;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Descargo>
 */
class DescargoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reclamo_id' => Reclamo::factory(),
            'user_id' => User::factory(),
            'descripcion' => fake()->paragraph(),
            'evidencia_url' => fake()->optional(30)->url(),
        ];
    }
}

