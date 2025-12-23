@extends('layouts.public')

@section('title', 'Resultados - ' . $categoria->nombre)

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Resultados - {{ $categoria->nombre }}</h1>
            <p class="text-muted">Torneo: {{ $categoria->torneo->nombre }} ({{ $categoria->torneo->temporada }})</p>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('resultados.index', $categoria) }}" class="row g-3">
                <div class="col-md-4">
                    <label for="fecha_desde" class="form-label">Fecha Desde</label>
                    <input type="date" class="form-control" id="fecha_desde" name="fecha_desde" value="{{ request('fecha_desde') }}">
                </div>
                <div class="col-md-4">
                    <label for="fecha_hasta" class="form-label">Fecha Hasta</label>
                    <input type="date" class="form-control" id="fecha_hasta" name="fecha_hasta" value="{{ request('fecha_hasta') }}">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filtrar</button>
                    <a href="{{ route('resultados.index', $categoria) }}" class="btn btn-secondary">Limpiar</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Lista de Resultados -->
    @if($partidos->count() > 0)
        <div class="row">
            @foreach($partidos->groupBy('fecha') as $fecha => $partidosFecha)
                <div class="col-12 mb-4">
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">{{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }}</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Hora</th>
                                            <th>Local</th>
                                            <th>Resultado</th>
                                            <th>Visitante</th>
                                            <th>Cancha</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($partidosFecha as $partido)
                                            <tr>
                                                <td>{{ \Carbon\Carbon::parse($partido->hora)->format('H:i') }}</td>
                                                <td><strong>{{ $partido->local->nombre }}</strong></td>
                                                <td class="text-center">
                                                    <span class="badge bg-primary fs-6 px-3 py-2">
                                                        {{ $partido->goles_local }} - {{ $partido->goles_visitante }}
                                                    </span>
                                                </td>
                                                <td><strong>{{ $partido->visitante->nombre }}</strong></td>
                                                <td>{{ $partido->cancha->nombre }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center">
            {{ $partidos->links() }}
        </div>
    @else
        <div class="alert alert-info">
            No hay resultados disponibles para esta categoría en el rango de fechas seleccionado.
        </div>
    @endif
</div>
@endsection

