<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AprobarSolicitudEquipoRequest;
use App\Http\Requests\RechazarSolicitudEquipoRequest;
use App\Models\SolicitudEquipo;
use App\Models\Equipo;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class SolicitudEquipoController extends Controller
{
    /**
     * Registrar acción en audit log
     */
    private function registrarAuditLog(string $accion, SolicitudEquipo $solicitud, array $payload = []): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'accion' => $accion,
            'entidad' => 'solicitud_equipo',
            'entidad_id' => $solicitud->id,
            'payload' => $payload,
            'created_at' => now(),
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = SolicitudEquipo::with(['torneo', 'categoria']);

        // Filtro por estado
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $solicitudes = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.solicitud-equipo.index', compact('solicitudes'));
    }

    /**
     * Display the specified resource.
     */
    public function show(SolicitudEquipo $solicitudEquipo)
    {
        $solicitudEquipo->load(['torneo', 'categoria']);
        return view('admin.solicitud-equipo.show', compact('solicitudEquipo'));
    }

    /**
     * Aprobar solicitud
     */
    public function aprobar(AprobarSolicitudEquipoRequest $request, SolicitudEquipo $solicitudEquipo)
    {
        if ($solicitudEquipo->estado !== 'pendiente') {
            return redirect()->route('admin.solicitud-equipo.show', $solicitudEquipo)
                ->with('error', 'Solo se pueden aprobar solicitudes pendientes.');
        }

        // Actualizar solicitud
        $solicitudEquipo->update([
            'estado' => 'aprobada',
            'fecha_ingreso' => $request->fecha_ingreso,
            'modo_ingreso' => $request->modo_ingreso,
        ]);

        // Crear equipo
        $equipo = Equipo::create([
            'categoria_id' => $solicitudEquipo->categoria_id,
            'nombre' => $solicitudEquipo->nombre,
            'color1' => $solicitudEquipo->color1,
            'color2' => $solicitudEquipo->color2,
            'logo_url' => $solicitudEquipo->logo_url,
            'estado' => 'activo',
            'dt_user_id' => null,
        ]);

        // Registrar en audit log
        $this->registrarAuditLog('aprobar', $solicitudEquipo, [
            'fecha_ingreso' => $request->fecha_ingreso,
            'modo_ingreso' => $request->modo_ingreso,
            'equipo_id' => $equipo->id,
        ]);

        return redirect()->route('admin.solicitud-equipo.index')
            ->with('success', 'Solicitud aprobada y equipo creado exitosamente.');
    }

    /**
     * Poner en lista de espera
     */
    public function listaEspera(SolicitudEquipo $solicitudEquipo)
    {
        if ($solicitudEquipo->estado !== 'pendiente') {
            return redirect()->route('admin.solicitud-equipo.show', $solicitudEquipo)
                ->with('error', 'Solo se pueden poner en lista de espera solicitudes pendientes.');
        }

        $solicitudEquipo->update([
            'estado' => 'lista_espera',
        ]);

        // Registrar en audit log
        $this->registrarAuditLog('lista_espera', $solicitudEquipo);

        return redirect()->route('admin.solicitud-equipo.index')
            ->with('success', 'Solicitud puesta en lista de espera.');
    }

    /**
     * Rechazar solicitud
     */
    public function rechazar(RechazarSolicitudEquipoRequest $request, SolicitudEquipo $solicitudEquipo)
    {
        if ($solicitudEquipo->estado !== 'pendiente') {
            return redirect()->route('admin.solicitud-equipo.show', $solicitudEquipo)
                ->with('error', 'Solo se pueden rechazar solicitudes pendientes.');
        }

        $solicitudEquipo->update([
            'estado' => 'rechazada',
            'motivo_rechazo' => $request->motivo_rechazo,
        ]);

        // Registrar en audit log
        $this->registrarAuditLog('rechazar', $solicitudEquipo, [
            'motivo_rechazo' => $request->motivo_rechazo,
        ]);

        return redirect()->route('admin.solicitud-equipo.index')
            ->with('success', 'Solicitud rechazada.');
    }
}

