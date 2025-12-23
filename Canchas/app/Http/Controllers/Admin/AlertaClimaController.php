<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAlertaClimaRequest;
use App\Http\Requests\UpdateAlertaClimaRequest;
use App\Models\AlertaClima;
use Illuminate\Http\Request;

class AlertaClimaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $alertas = AlertaClima::orderBy('fecha', 'desc')->paginate(15);
        return view('admin.alerta-clima.index', compact('alertas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.alerta-clima.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAlertaClimaRequest $request)
    {
        $data = $request->validated();
        $data['activo'] = $request->has('activo');

        AlertaClima::create($data);

        return redirect()->route('admin.alerta-clima.index')
            ->with('success', 'Alerta de clima creada exitosamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AlertaClima $alertaClima)
    {
        return view('admin.alerta-clima.edit', compact('alertaClima'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAlertaClimaRequest $request, AlertaClima $alertaClima)
    {
        $data = $request->validated();
        $data['activo'] = $request->has('activo');

        $alertaClima->update($data);

        return redirect()->route('admin.alerta-clima.index')
            ->with('success', 'Alerta de clima actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AlertaClima $alertaClima)
    {
        $alertaClima->delete();

        return redirect()->route('admin.alerta-clima.index')
            ->with('success', 'Alerta de clima eliminada exitosamente.');
    }
}

