<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Partido;
use App\Models\Reclamo;
use Illuminate\Http\Request;

class DTController extends Controller
{
    /**
     * Dashboard del DT
     */
    public function dashboard()
    {
        $user = auth()->user();
        $equipo = $user->equipos()->first();
        
        $stats = [
            'partidos_jugados' => 0,
            'partidos_pendientes' => 0,
            'reclamos_activos' => 0,
        ];

        if ($equipo) {
            $partidosIds = Partido::where('local_id', $equipo->id)
                ->orWhere('visitante_id', $equipo->id)
                ->pluck('id');

            $stats['partidos_jugados'] = Partido::whereIn('id', $partidosIds)
                ->where('estado', 'finalizado')
                ->count();

            $stats['partidos_pendientes'] = Partido::whereIn('id', $partidosIds)
                ->where('estado', 'programado')
                ->count();

            $stats['reclamos_activos'] = Reclamo::whereIn('partido_id', $partidosIds)
                ->whereIn('estado', ['ingresado', 'en_revision', 'solicitar_descargo'])
                ->count();
        }

        return view('dt.dashboard', compact('equipo', 'stats'));
    }

    /**
     * Ver mi equipo
     */
    public function miEquipo()
    {
        $user = auth()->user();
        $equipo = $user->equipos()->with(['categoria.torneo'])->first();

        if (!$equipo) {
            return redirect()->route('dt.dashboard')
                ->with('error', 'No tienes un equipo asignado.');
        }

        // Obtener próximos partidos
        $proximosPartidos = Partido::where(function($query) use ($equipo) {
            $query->where('local_id', $equipo->id)
                  ->orWhere('visitante_id', $equipo->id);
        })
        ->where('estado', 'programado')
        ->with(['local', 'visitante', 'cancha', 'categoria'])
        ->orderBy('fecha', 'asc')
        ->orderBy('hora', 'asc')
        ->limit(5)
        ->get();

        // Obtener últimos partidos
        $ultimosPartidos = Partido::where(function($query) use ($equipo) {
            $query->where('local_id', $equipo->id)
                  ->orWhere('visitante_id', $equipo->id);
        })
        ->where('estado', 'finalizado')
        ->with(['local', 'visitante', 'cancha', 'categoria'])
        ->orderBy('fecha', 'desc')
        ->orderBy('hora', 'desc')
        ->limit(5)
        ->get();

        return view('dt.mi-equipo', compact('equipo', 'proximosPartidos', 'ultimosPartidos'));
    }
}

