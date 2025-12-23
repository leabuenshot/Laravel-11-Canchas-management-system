<?php

namespace App\Http\Controllers;

use App\Models\Cancha;
use App\Models\Partido;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CancelacionesController extends Controller
{
    /**
     * Mostrar cancelaciones del día actual
     */
    public function index(Request $request)
    {
        $fecha = $request->filled('fecha') ? Carbon::parse($request->fecha) : Carbon::today();
        
        // Obtener partidos cancelados/reprogramados/en evaluación de hoy
        $partidos = Partido::whereDate('fecha', $fecha)
            ->whereIn('estado', ['cancelado_clima', 'en_evaluacion', 'reprogramado'])
            ->with(['cancha', 'local', 'visitante', 'categoria.torneo'])
            ->orderBy('hora', 'asc')
            ->get();

        // Agrupar por cancha
        $partidosPorCancha = $partidos->groupBy('cancha_id');

        // Obtener todas las canchas para mostrar incluso las sin partidos cancelados
        $canchas = Cancha::where('activo', true)->orderBy('nombre')->get();

        return view('cancelaciones.index', compact('partidosPorCancha', 'canchas', 'fecha'));
    }
}

