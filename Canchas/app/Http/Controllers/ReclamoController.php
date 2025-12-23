<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReclamoRequest;
use App\Http\Requests\StoreDescargoRequest;
use App\Models\Reclamo;
use App\Models\Partido;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReclamoController extends Controller
{
    /**
     * Mostrar formulario para crear reclamo sobre un partido
     */
    public function create(Partido $partido)
    {
        // Verificar autorización con Policy
        if (!Gate::allows('create', [Reclamo::class, $partido])) {
            abort(403, 'No tienes permiso para crear un reclamo sobre este partido.');
        }

        $partido->load(['local', 'visitante', 'categoria', 'torneo']);

        return view('reclamos.create', compact('partido'));
    }

    /**
     * Guardar reclamo
     */
    public function store(StoreReclamoRequest $request)
    {
        $partido = Partido::findOrFail($request->partido_id);

        // Verificar autorización con Policy
        if (!Gate::allows('create', [Reclamo::class, $partido])) {
            abort(403, 'No tienes permiso para crear un reclamo sobre este partido.');
        }

        Reclamo::create([
            'partido_id' => $request->partido_id,
            'creado_por_user_id' => auth()->id(),
            'tipo' => $request->tipo,
            'descripcion' => $request->descripcion,
            'evidencia_url' => $request->evidencia_url,
            'estado' => 'ingresado',
        ]);

        return redirect()->route('reclamos.mis-reclamos')
            ->with('success', 'Reclamo creado exitosamente.');
    }

    /**
     * Mostrar mis reclamos (DT)
     */
    public function misReclamos()
    {
        $user = auth()->user();
        
        if (!$user->isDT()) {
            abort(403, 'Solo los DT pueden ver sus reclamos.');
        }

        $equipo = $user->equipos()->first();
        if (!$equipo) {
            return view('reclamos.mis-reclamos', ['reclamos' => collect()]);
        }

        // Obtener partidos donde participa el equipo
        $partidosIds = Partido::where('local_id', $equipo->id)
            ->orWhere('visitante_id', $equipo->id)
            ->pluck('id');

        $reclamos = Reclamo::whereIn('partido_id', $partidosIds)
            ->with(['partido.local', 'partido.visitante', 'partido.categoria', 'descargos'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('reclamos.mis-reclamos', compact('reclamos'));
    }

    /**
     * Mostrar formulario para cargar descargo
     */
    public function crearDescargo(Reclamo $reclamo)
    {
        // Verificar autorización con Policy
        if (!Gate::allows('cargarDescargo', $reclamo)) {
            abort(403, 'No tienes permiso para cargar un descargo sobre este reclamo.');
        }

        $reclamo->load(['partido.local', 'partido.visitante', 'partido.categoria']);

        return view('reclamos.crear-descargo', compact('reclamo'));
    }

    /**
     * Guardar descargo
     */
    public function storeDescargo(StoreDescargoRequest $request, Reclamo $reclamo)
    {
        // Verificar autorización con Policy
        if (!Gate::allows('cargarDescargo', $reclamo)) {
            abort(403, 'No tienes permiso para cargar un descargo sobre este reclamo.');
        }

        $reclamo->descargos()->create([
            'user_id' => auth()->id(),
            'descripcion' => $request->descripcion,
            'evidencia_url' => $request->evidencia_url,
        ]);

        return redirect()->route('reclamos.mis-reclamos')
            ->with('success', 'Descargo cargado exitosamente.');
    }

    /**
     * Mostrar detalle de reclamo
     */
    public function show(Reclamo $reclamo)
    {
        // Verificar autorización con Policy
        if (!Gate::allows('view', $reclamo)) {
            abort(403, 'No tienes permiso para ver este reclamo.');
        }

        $reclamo->load(['partido.local', 'partido.visitante', 'partido.categoria', 'creadoPor', 'descargos.user']);

        return view('reclamos.show', compact('reclamo'));
    }
}

