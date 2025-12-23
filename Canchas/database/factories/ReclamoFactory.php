<?php

namespace Database\Factories;

use App\Models\Partido;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Reclamo>
 */
class ReclamoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'partido_id' => Partido::factory(),
            'creado_por_user_id' => User::factory(),
            'tipo' => fake()->randomElement(['disciplinario', 'arbitraje', 'infraestructura', 'otro']),
            'descripcion' => fake()->paragraph(),
            'evidencia_url' => fake()->optional(40)->url(),
            'estado' => fake()->randomElement(['pendiente', 'en_revision', 'resuelto', 'rechazado']),
        ];
    }
}

