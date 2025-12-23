<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Partido;
use Illuminate\Http\Request;

class ResultadoController extends Controller
{
    /**
     * Mostrar resultados de una categoría
     */
    public function index(Categoria $categoria, Request $request)
    {
        $query = Partido::where('categoria_id', $categoria->id)
            ->where('estado', 'finalizado')
            ->with(['cancha', 'local', 'visitante'])
            ->orderBy('fecha', 'desc')
            ->orderBy('hora', 'desc');

        // Filtro por fecha
        if ($request->filled('fecha_desde')) {
            $query->where('fecha', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->where('fecha', '<=', $request->fecha_hasta);
        }

        $partidos = $query->paginate(20);

        $categoria->load('torneo');

        return view('resultados.index', compact('categoria', 'partidos'));
    }
}

