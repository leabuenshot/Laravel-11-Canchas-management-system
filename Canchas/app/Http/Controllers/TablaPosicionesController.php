<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Partido;
use App\Models\Equipo;
use Illuminate\Http\Request;

class TablaPosicionesController extends Controller
{
    /**
     * Mostrar tabla de posiciones de una categoría
     */
    public function index(Categoria $categoria)
    {
        $categoria->load('torneo');

        // Obtener todos los equipos de la categoría
        $equipos = Equipo::where('categoria_id', $categoria->id)->get();

        // Obtener todos los partidos finalizados de la categoría
        $partidos = Partido::where('categoria_id', $categoria->id)
            ->where('estado', 'finalizado')
            ->whereNotNull('goles_local')
            ->whereNotNull('goles_visitante')
            ->get();

        // Calcular estadísticas para cada equipo
        $tabla = [];
        
        foreach ($equipos as $equipo) {
            $estadisticas = [
                'equipo' => $equipo,
                'PJ' => 0,  // Partidos Jugados
                'PG' => 0,  // Partidos Ganados
                'PE' => 0,  // Partidos Empatados
                'PP' => 0,  // Partidos Perdidos
                'GF' => 0,  // Goles a Favor
                'GC' => 0,  // Goles en Contra
                'DG' => 0,  // Diferencia de Goles
                'PTS' => 0, // Puntos
            ];

            // Procesar partidos donde el equipo es local
            foreach ($partidos->where('local_id', $equipo->id) as $partido) {
                $estadisticas['PJ']++;
                $estadisticas['GF'] += $partido->goles_local;
                $estadisticas['GC'] += $partido->goles_visitante;

                if ($partido->goles_local > $partido->goles_visitante) {
                    $estadisticas['PG']++;
                    $estadisticas['PTS'] += 3;
                } elseif ($partido->goles_local == $partido->goles_visitante) {
                    $estadisticas['PE']++;
                    $estadisticas['PTS'] += 1;
                } else {
                    $estadisticas['PP']++;
                }
            }

            // Procesar partidos donde el equipo es visitante
            foreach ($partidos->where('visitante_id', $equipo->id) as $partido) {
                $estadisticas['PJ']++;
                $estadisticas['GF'] += $partido->goles_visitante;
                $estadisticas['GC'] += $partido->goles_local;

                if ($partido->goles_visitante > $partido->goles_local) {
                    $estadisticas['PG']++;
                    $estadisticas['PTS'] += 3;
                } elseif ($partido->goles_visitante == $partido->goles_local) {
                    $estadisticas['PE']++;
                    $estadisticas['PTS'] += 1;
                } else {
                    $estadisticas['PP']++;
                }
            }

            // Calcular diferencia de goles
            $estadisticas['DG'] = $estadisticas['GF'] - $estadisticas['GC'];

            $tabla[] = $estadisticas;
        }

        // Ordenar: PTS desc, DG desc, GF desc, nombre asc
        usort($tabla, function ($a, $b) {
            // Primero por puntos (descendente)
            if ($a['PTS'] != $b['PTS']) {
                return $b['PTS'] <=> $a['PTS'];
            }
            
            // Luego por diferencia de goles (descendente)
            if ($a['DG'] != $b['DG']) {
                return $b['DG'] <=> $a['DG'];
            }
            
            // Luego por goles a favor (descendente)
            if ($a['GF'] != $b['GF']) {
                return $b['GF'] <=> $a['GF'];
            }
            
            // Finalmente por nombre (ascendente)
            return strcmp($a['equipo']->nombre, $b['equipo']->nombre);
        });

        // Agregar posición
        $posicion = 1;
        foreach ($tabla as &$fila) {
            $fila['posicion'] = $posicion++;
        }

        return view('tabla-posiciones.index', compact('categoria', 'tabla'));
    }
}

