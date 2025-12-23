<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCanchaRequest;
use App\Http\Requests\UpdateCanchaRequest;
use App\Models\Cancha;
use App\Models\Partido;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CanchaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $canchas = Cancha::latest()->paginate(15);
        return view('admin.canchas.index', compact('canchas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.canchas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCanchaRequest $request)
    {
        $data = $request->validated();
        $data['drenaje'] = $request->has('drenaje');
        $data['activo'] = $request->has('activo');

        Cancha::create($data);

        return redirect()->route('admin.canchas.index')
            ->with('success', 'Cancha creada exitosamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cancha $cancha)
    {
        return view('admin.canchas.edit', compact('cancha'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCanchaRequest $request, Cancha $cancha)
    {
        $data = $request->validated();
        $data['drenaje'] = $request->has('drenaje');
        $data['activo'] = $request->has('activo');

        $cancha->update($data);

        return redirect()->route('admin.canchas.index')
            ->with('success', 'Cancha actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cancha $cancha)
    {
        // Verificar si tiene partidos asociados
        if ($cancha->partidos()->count() > 0) {
            return redirect()->route('admin.canchas.index')
                ->with('error', 'No se puede eliminar la cancha porque tiene partidos asociados.');
        }

        $cancha->delete();

        return redirect()->route('admin.canchas.index')
            ->with('success', 'Cancha eliminada exitosamente.');
    }

    /**
     * Cancelar todos los partidos de una cancha en una fecha por clima
     */
    public function cancelarPorClima(Request $request, Cancha $cancha)
    {
        $request->validate([
            'fecha' => ['required', 'date'],
        ]);

        $fecha = Carbon::parse($request->fecha)->format('Y-m-d');

        // Obtener partidos de la cancha en esa fecha
        $partidos = Partido::where('cancha_id', $cancha->id)
            ->whereDate('fecha', $fecha)
            ->get();

        $partidosActualizados = 0;

        foreach ($partidos as $partido) {
            $estadoAnterior = $partido->estado;
            
            $partido->update([
                'estado' => 'cancelado_clima',
                'motivo' => 'clima',
            ]);

            // Registrar en audit log
            AuditLog::create([
                'user_id' => auth()->id(),
                'accion' => 'cancelar_por_clima',
                'entidad' => 'partido',
                'entidad_id' => $partido->id,
                'payload' => [
                    'cancha_id' => $cancha->id,
                    'cancha_nombre' => $cancha->nombre,
                    'fecha' => $fecha,
                    'estado_anterior' => $estadoAnterior,
                ],
                'created_at' => now(),
            ]);

            $partidosActualizados++;
        }

        if ($partidosActualizados > 0) {
            return redirect()->back()
                ->with('success', "Se cancelaron {$partidosActualizados} partido(s) de la cancha {$cancha->nombre} para la fecha {$fecha}.");
        }

        return redirect()->back()
            ->with('info', "No se encontraron partidos para cancelar en la cancha {$cancha->nombre} para la fecha {$fecha}.");
    }
}

