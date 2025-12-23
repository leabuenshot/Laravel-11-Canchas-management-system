<?php

namespace Database\Factories;

use App\Models\Torneo;
use App\Models\Categoria;
use App\Models\Cancha;
use App\Models\Equipo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Partido>
 */
class PartidoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $fecha = fake()->dateTimeBetween('now', '+3 months');
        
        return [
            'torneo_id' => Torneo::factory(),
            'categoria_id' => Categoria::factory(),
            'fecha' => $fecha,
            'hora' => fake()->time('H:i'),
            'cancha_id' => Cancha::factory(),
            'local_id' => Equipo::factory(),
            'visitante_id' => Equipo::factory(),
            'goles_local' => fake()->optional(50)->numberBetween(0, 5),
            'goles_visitante' => fake()->optional(50)->numberBetween(0, 5),
            'estado' => fake()->randomElement(['programado', 'en_curso', 'finalizado', 'suspendido', 'cancelado']),
            'motivo' => fake()->optional(20)->sentence(),
            'fixture_version' => 1,
        ];
    }
}

