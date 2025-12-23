<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AuditLog>
 */
class AuditLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'accion' => fake()->randomElement(['create', 'update', 'delete', 'view', 'export']),
            'entidad' => fake()->randomElement(['torneo', 'categoria', 'equipo', 'partido', 'reclamo', 'usuario']),
            'entidad_id' => fake()->optional()->numberBetween(1, 100),
            'payload' => fake()->optional()->json(),
            'created_at' => fake()->dateTimeBetween('-1 month', 'now'),
        ];
    }
}

