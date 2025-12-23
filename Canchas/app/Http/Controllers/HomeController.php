<?php

namespace App\Http\Controllers;

use App\Models\AlertaClima;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Mostrar la página de inicio pública
     */
    public function index()
    {
        // Buscar alerta activa para hoy
        $alertaClima = AlertaClima::where('activo', true)
            ->whereDate('fecha', Carbon::today())
            ->first();

        // Obtener categorías de torneos activos
        $categorias = Categoria::whereHas('torneo', function ($query) {
            $query->where('activo', true);
        })->with('torneo')->orderBy('nombre')->get();

        return view('home', compact('alertaClima', 'categorias'));
    }
}

