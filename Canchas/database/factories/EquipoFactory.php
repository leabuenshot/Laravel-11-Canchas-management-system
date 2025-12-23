<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Equipo>
 */
class EquipoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'categoria_id' => Categoria::factory(),
            'nombre' => fake()->company() . ' FC',
            'color1' => fake()->hexColor(),
            'color2' => fake()->hexColor(),
            'logo_url' => fake()->optional()->imageUrl(200, 200, 'sports'),
            'estado' => fake()->randomElement(['activo', 'suspendido', 'retirado']),
            'dt_user_id' => null, // Se asignará manualmente en seeders
        ];
    }
}

