<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSolicitudEquipoRequest;
use App\Models\SolicitudEquipo;
use App\Models\Categoria;
use Illuminate\Http\Request;

class SolicitudEquipoController extends Controller
{
    /**
     * Mostrar formulario de solicitud
     */
    public function create()
    {
        $categorias = Categoria::with('torneo')
            ->whereHas('torneo', function($query) {
                $query->where('activo', true);
            })
            ->orderBy('nombre')
            ->get();

        return view('solicitud-equipo.create', compact('categorias'));
    }

    /**
     * Guardar solicitud
     */
    public function store(StoreSolicitudEquipoRequest $request)
    {
        $categoria = Categoria::findOrFail($request->categoria_id);

        // Procesar colores (formato: "color1,color2" o solo "color1")
        $colores = $request->colores ? explode(',', $request->colores) : [null, null];
        $color1 = trim($colores[0] ?? '');
        $color2 = trim($colores[1] ?? '');

        SolicitudEquipo::create([
            'torneo_id' => $categoria->torneo_id,
            'categoria_id' => $request->categoria_id,
            'nombre' => $request->nombre_equipo,
            'responsable_nombre' => $request->responsable_nombre,
            'contacto' => $request->responsable_contacto,
            'color1' => $color1 ?: null,
            'color2' => $color2 ?: null,
            'logo_url' => $request->logo_url,
            'comentario' => $request->comentario,
            'estado' => 'pendiente',
        ]);

        return redirect()->route('solicitud-equipo.create')
            ->with('success', 'Solicitud enviada exitosamente. Será revisada por los administradores.');
    }
}

