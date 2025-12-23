<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateEstadoReclamoRequest;
use App\Models\Reclamo;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class ReclamoController extends Controller
{
    /**
     * Registrar acción en audit log
     */
    private function registrarAuditLog(string $accion, Reclamo $reclamo, array $payload = []): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'accion' => $accion,
            'entidad' => 'reclamo',
            'entidad_id' => $reclamo->id,
            'payload' => $payload,
            'created_at' => now(),
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Reclamo::with(['partido.local', 'partido.visitante', 'partido.categoria', 'creadoPor', 'descargos']);

        // Filtros
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        $reclamos = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.reclamos.index', compact('reclamos'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Reclamo $reclamo)
    {
        $reclamo->load(['partido.local', 'partido.visitante', 'partido.categoria', 'partido.torneo', 'creadoPor', 'descargos.user']);
        return view('admin.reclamos.show', compact('reclamo'));
    }

    /**
     * Cambiar estado del reclamo
     */
    public function cambiarEstado(UpdateEstadoReclamoRequest $request, Reclamo $reclamo)
    {
        $estadoAnterior = $reclamo->estado;
        
        $reclamo->update([
            'estado' => $request->estado,
        ]);

        // Registrar en audit log
        $this->registrarAuditLog('cambiar_estado', $reclamo, [
            'estado_anterior' => $estadoAnterior,
            'estado_nuevo' => $request->estado,
        ]);

        // Si se resuelve, registrar acción especial
        if ($request->estado === 'resuelto') {
            $this->registrarAuditLog('resolver', $reclamo, [
                'estado_anterior' => $estadoAnterior,
            ]);
        }

        return redirect()->route('admin.reclamos.show', $reclamo)
            ->with('success', 'Estado actualizado exitosamente.');
    }

    /**
     * Solicitar descargo al rival
     */
    public function solicitarDescargo(Reclamo $reclamo)
    {
        if ($reclamo->estado !== 'en_revision') {
            return redirect()->route('admin.reclamos.show', $reclamo)
                ->with('error', 'Solo se puede solicitar descargo cuando el reclamo está en revisión.');
        }

        $estadoAnterior = $reclamo->estado;
        
        $reclamo->update([
            'estado' => 'solicitar_descargo',
        ]);

        // Registrar en audit log
        $this->registrarAuditLog('solicitar_descargo', $reclamo, [
            'estado_anterior' => $estadoAnterior,
        ]);

        return redirect()->route('admin.reclamos.show', $reclamo)
            ->with('success', 'Se ha solicitado el descargo al equipo rival.');
    }
}


