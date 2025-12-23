<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEquipoRequest;
use App\Http\Requests\UpdateEquipoRequest;
use App\Models\Equipo;
use App\Models\Categoria;
use App\Models\User;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $equipos = Equipo::with(['categoria.torneo', 'dt'])->latest()->paginate(15);
        return view('admin.equipos.index', compact('equipos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias = Categoria::with('torneo')->orderBy('nombre')->get();
        $dts = User::where('role', 'DT')->orderBy('name')->get();
        return view('admin.equipos.create', compact('categorias', 'dts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEquipoRequest $request)
    {
        Equipo::create($request->validated());

        return redirect()->route('admin.equipos.index')
            ->with('success', 'Equipo creado exitosamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Equipo $equipo)
    {
        $categorias = Categoria::with('torneo')->orderBy('nombre')->get();
        $dts = User::where('role', 'DT')->orderBy('name')->get();
        return view('admin.equipos.edit', compact('equipo', 'categorias', 'dts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEquipoRequest $request, Equipo $equipo)
    {
        $equipo->update($request->validated());

        return redirect()->route('admin.equipos.index')
            ->with('success', 'Equipo actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Equipo $equipo)
    {
        // Verificar si tiene partidos asociados
        $partidosLocal = $equipo->partidosLocal()->count();
        $partidosVisitante = $equipo->partidosVisitante()->count();
        
        if ($partidosLocal > 0 || $partidosVisitante > 0) {
            return redirect()->route('admin.equipos.index')
                ->with('error', 'No se puede eliminar el equipo porque tiene partidos asociados.');
        }

        $equipo->delete();

        return redirect()->route('admin.equipos.index')
            ->with('success', 'Equipo eliminado exitosamente.');
    }
}

