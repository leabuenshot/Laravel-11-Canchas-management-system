<?php

namespace Database\Seeders;

use App\Models\Torneo;
use App\Models\Categoria;
use App\Models\Cancha;
use App\Models\Equipo;
use App\Models\Partido;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener usuarios DT para asignar a equipos
        $dts = User::where('role', 'DT')->get();
        
        // 1. Crear torneo activo
        $torneo = Torneo::create([
            'nombre' => 'Torneo Apertura 2024',
            'temporada' => '2024/2025',
            'activo' => true,
        ]);

        // 2. Crear 2 categorías
        $categoria1 = Categoria::create([
            'torneo_id' => $torneo->id,
            'nombre' => 'Primera División',
        ]);

        $categoria2 = Categoria::create([
            'torneo_id' => $torneo->id,
            'nombre' => 'Segunda División',
        ]);

        // 3. Crear 2 canchas
        $cancha1 = Cancha::create([
            'nombre' => 'Cancha Central',
            'ubicacion' => 'Av. Principal 123',
            'drenaje' => true,
            'activo' => true,
        ]);

        $cancha2 = Cancha::create([
            'nombre' => 'Cancha Auxiliar',
            'ubicacion' => 'Calle Secundaria 456',
            'drenaje' => false,
            'activo' => true,
        ]);

        // 4. Crear 6 equipos (3 por categoría)
        $equiposCategoria1 = [];
        $equiposCategoria1[] = Equipo::create([
            'categoria_id' => $categoria1->id,
            'nombre' => 'Club Deportivo Los Leones',
            'color1' => '#FF0000',
            'color2' => '#FFFFFF',
            'logo_url' => null,
            'estado' => 'activo',
            'dt_user_id' => $dts->isNotEmpty() ? $dts->first()->id : null,
        ]);

        $equiposCategoria1[] = Equipo::create([
            'categoria_id' => $categoria1->id,
            'nombre' => 'Atlético San Martín',
            'color1' => '#0000FF',
            'color2' => '#FFFF00',
            'logo_url' => null,
            'estado' => 'activo',
            'dt_user_id' => $dts->count() > 1 ? $dts->get(1)->id : null,
        ]);

        $equiposCategoria1[] = Equipo::create([
            'categoria_id' => $categoria1->id,
            'nombre' => 'River Plate FC',
            'color1' => '#FF0000',
            'color2' => '#000000',
            'logo_url' => null,
            'estado' => 'activo',
            'dt_user_id' => null,
        ]);

        $equiposCategoria2 = [];
        $equiposCategoria2[] = Equipo::create([
            'categoria_id' => $categoria2->id,
            'nombre' => 'Boca Juniors FC',
            'color1' => '#0000FF',
            'color2' => '#FFFF00',
            'logo_url' => null,
            'estado' => 'activo',
            'dt_user_id' => null,
        ]);

        $equiposCategoria2[] = Equipo::create([
            'categoria_id' => $categoria2->id,
            'nombre' => 'Independiente SC',
            'color1' => '#FF0000',
            'color2' => '#FFFFFF',
            'logo_url' => null,
            'estado' => 'activo',
            'dt_user_id' => null,
        ]);

        $equiposCategoria2[] = Equipo::create([
            'categoria_id' => $categoria2->id,
            'nombre' => 'Racing Club',
            'color1' => '#0000FF',
            'color2' => '#FFFFFF',
            'logo_url' => null,
            'estado' => 'activo',
            'dt_user_id' => null,
        ]);

        // 5. Crear 6 partidos
        $fechaBase = Carbon::now()->addDays(7);

        // Partidos Categoría 1
        Partido::create([
            'torneo_id' => $torneo->id,
            'categoria_id' => $categoria1->id,
            'fecha' => $fechaBase->copy()->format('Y-m-d'),
            'hora' => '16:00:00',
            'cancha_id' => $cancha1->id,
            'local_id' => $equiposCategoria1[0]->id,
            'visitante_id' => $equiposCategoria1[1]->id,
            'goles_local' => null,
            'goles_visitante' => null,
            'estado' => 'programado',
            'motivo' => null,
            'fixture_version' => 1,
        ]);

        Partido::create([
            'torneo_id' => $torneo->id,
            'categoria_id' => $categoria1->id,
            'fecha' => $fechaBase->copy()->addDays(1)->format('Y-m-d'),
            'hora' => '18:00:00',
            'cancha_id' => $cancha1->id,
            'local_id' => $equiposCategoria1[1]->id,
            'visitante_id' => $equiposCategoria1[2]->id,
            'goles_local' => 2,
            'goles_visitante' => 1,
            'estado' => 'finalizado',
            'motivo' => null,
            'fixture_version' => 1,
        ]);

        Partido::create([
            'torneo_id' => $torneo->id,
            'categoria_id' => $categoria1->id,
            'fecha' => $fechaBase->copy()->addDays(2)->format('Y-m-d'),
            'hora' => '17:00:00',
            'cancha_id' => $cancha2->id,
            'local_id' => $equiposCategoria1[2]->id,
            'visitante_id' => $equiposCategoria1[0]->id,
            'goles_local' => null,
            'goles_visitante' => null,
            'estado' => 'programado',
            'motivo' => null,
            'fixture_version' => 1,
        ]);

        // Partidos Categoría 2
        Partido::create([
            'torneo_id' => $torneo->id,
            'categoria_id' => $categoria2->id,
            'fecha' => $fechaBase->copy()->format('Y-m-d'),
            'hora' => '15:00:00',
            'cancha_id' => $cancha2->id,
            'local_id' => $equiposCategoria2[0]->id,
            'visitante_id' => $equiposCategoria2[1]->id,
            'goles_local' => 1,
            'goles_visitante' => 1,
            'estado' => 'finalizado',
            'motivo' => null,
            'fixture_version' => 1,
        ]);

        Partido::create([
            'torneo_id' => $torneo->id,
            'categoria_id' => $categoria2->id,
            'fecha' => $fechaBase->copy()->addDays(1)->format('Y-m-d'),
            'hora' => '19:00:00',
            'cancha_id' => $cancha1->id,
            'local_id' => $equiposCategoria2[1]->id,
            'visitante_id' => $equiposCategoria2[2]->id,
            'goles_local' => null,
            'goles_visitante' => null,
            'estado' => 'programado',
            'motivo' => null,
            'fixture_version' => 1,
        ]);

        Partido::create([
            'torneo_id' => $torneo->id,
            'categoria_id' => $categoria2->id,
            'fecha' => $fechaBase->copy()->addDays(3)->format('Y-m-d'),
            'hora' => '16:30:00',
            'cancha_id' => $cancha2->id,
            'local_id' => $equiposCategoria2[2]->id,
            'visitante_id' => $equiposCategoria2[0]->id,
            'goles_local' => null,
            'goles_visitante' => null,
            'estado' => 'programado',
            'motivo' => null,
            'fixture_version' => 1,
        ]);
    }
}

