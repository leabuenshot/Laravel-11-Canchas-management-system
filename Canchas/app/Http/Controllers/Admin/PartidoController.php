<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePartidoRequest;
use App\Http\Requests\UpdatePartidoRequest;
use App\Http\Requests\CargarResultadoPartidoRequest;
use App\Models\Partido;
use App\Models\Torneo;
use App\Models\Categoria;
use App\Models\Cancha;
use App\Models\Equipo;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class PartidoController extends Controller
{
    /**
     * Registrar acción en audit log
     */
    private function registrarAuditLog(string $accion, Partido $partido, array $payload = []): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'accion' => $accion,
            'entidad' => 'partido',
            'entidad_id' => $partido->id,
            'payload' => $payload,
            'created_at' => now(),
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Partido::with(['torneo', 'categoria', 'cancha', 'local', 'visitante']);

        // Filtros
        if ($request->filled('torneo_id')) {
            $query->where('torneo_id', $request->torneo_id);
        }

        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->categoria_id);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('fecha_desde')) {
            $query->where('fecha', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->where('fecha', '<=', $request->fecha_hasta);
        }

        $partidos = $query->orderBy('fecha', 'desc')
            ->orderBy('hora', 'desc')
            ->paginate(20);

        $torneos = Torneo::where('activo', true)->orderBy('nombre')->get();
        $categorias = Categoria::with('torneo')->orderBy('nombre')->get();

        return view('admin.partidos.index', compact('partidos', 'torneos', 'categorias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $torneos = Torneo::where('activo', true)->orderBy('nombre')->get();
        $categorias = Categoria::with('torneo')->orderBy('nombre')->get();
        $canchas = Cancha::where('activo', true)->orderBy('nombre')->get();
        $equipos = Equipo::with('categoria')->orderBy('nombre')->get();

        return view('admin.partidos.create', compact('torneos', 'categorias', 'canchas', 'equipos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePartidoRequest $request)
    {
        $data = $request->validated();
        $data['fixture_version'] = $data['fixture_version'] ?? 1;

        $partido = Partido::create($data);

        // Registrar en audit log
        $this->registrarAuditLog('create', $partido, [
            'torneo_id' => $partido->torneo_id,
            'categoria_id' => $partido->categoria_id,
            'fecha' => $partido->fecha->format('Y-m-d'),
            'hora' => $partido->hora,
            'local_id' => $partido->local_id,
            'visitante_id' => $partido->visitante_id,
        ]);

        return redirect()->route('admin.partidos.index')
            ->with('success', 'Partido creado exitosamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Partido $partido)
    {
        $torneos = Torneo::where('activo', true)->orderBy('nombre')->get();
        $categorias = Categoria::with('torneo')->orderBy('nombre')->get();
        $canchas = Cancha::where('activo', true)->orderBy('nombre')->get();
        $equipos = Equipo::with('categoria')->orderBy('nombre')->get();

        return view('admin.partidos.edit', compact('partido', 'torneos', 'categorias', 'canchas', 'equipos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePartidoRequest $request, Partido $partido)
    {
        $dataAnterior = [
            'torneo_id' => $partido->torneo_id,
            'categoria_id' => $partido->categoria_id,
            'fecha' => $partido->fecha->format('Y-m-d'),
            'hora' => $partido->hora,
            'cancha_id' => $partido->cancha_id,
            'local_id' => $partido->local_id,
            'visitante_id' => $partido->visitante_id,
            'estado' => $partido->estado,
        ];

        $partido->update($request->validated());

        // Registrar en audit log
        $this->registrarAuditLog('update', $partido, [
            'anterior' => $dataAnterior,
            'nuevo' => [
                'torneo_id' => $partido->torneo_id,
                'categoria_id' => $partido->categoria_id,
                'fecha' => $partido->fecha->format('Y-m-d'),
                'hora' => $partido->hora,
                'cancha_id' => $partido->cancha_id,
                'local_id' => $partido->local_id,
                'visitante_id' => $partido->visitante_id,
                'estado' => $partido->estado,
            ],
        ]);

        return redirect()->route('admin.partidos.index')
            ->with('success', 'Partido actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Partido $partido)
    {
        // Verificar si tiene reclamos asociados
        if ($partido->reclamos()->count() > 0) {
            return redirect()->route('admin.partidos.index')
                ->with('error', 'No se puede eliminar el partido porque tiene reclamos asociados.');
        }

        $partidoId = $partido->id;
        $partido->delete();

        // Registrar en audit log
        AuditLog::create([
            'user_id' => auth()->id(),
            'accion' => 'delete',
            'entidad' => 'partido',
            'entidad_id' => $partidoId,
            'payload' => ['partido_eliminado' => true],
            'created_at' => now(),
        ]);

        return redirect()->route('admin.partidos.index')
            ->with('success', 'Partido eliminado exitosamente.');
    }

    /**
     * Cargar resultado del partido
     */
    public function cargarResultado(CargarResultadoPartidoRequest $request, Partido $partido)
    {
        $estadoAnterior = $partido->estado;
        
        $partido->update([
            'goles_local' => $request->goles_local,
            'goles_visitante' => $request->goles_visitante,
            'estado' => 'finalizado',
        ]);

        // Registrar en audit log
        $this->registrarAuditLog('cargar_resultado', $partido, [
            'goles_local' => $request->goles_local,
            'goles_visitante' => $request->goles_visitante,
            'estado_anterior' => $estadoAnterior,
        ]);

        return redirect()->route('admin.partidos.index')
            ->with('success', 'Resultado cargado exitosamente.');
    }
}

