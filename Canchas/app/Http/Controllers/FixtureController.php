<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Partido;
use Illuminate\Http\Request;

class FixtureController extends Controller
{
    /**
     * Mostrar fixture de una categoría
     */
    public function index(Categoria $categoria, Request $request)
    {
        $query = Partido::where('categoria_id', $categoria->id)
            ->with(['cancha', 'local', 'visitante'])
            ->orderBy('fecha', 'asc')
            ->orderBy('hora', 'asc');

        // Filtro por fecha
        if ($request->filled('fecha_desde')) {
            $query->where('fecha', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->where('fecha', '<=', $request->fecha_hasta);
        }

        $partidos = $query->get();

        $categoria->load('torneo');

        return view('fixture.index', compact('categoria', 'partidos'));
    }
}

