@extends('layouts.public')

@section('title', 'Cancelaciones')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Cancelaciones y Reprogramaciones</h1>
            <p class="text-muted">Partidos cancelados, reprogramados o en evaluación</p>
        </div>
    </div>

    <!-- Filtro de fecha -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('cancelaciones.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label for="fecha" class="form-label">Fecha</label>
                    <input type="date" class="form-control" id="fecha" name="fecha" value="{{ $fecha->format('Y-m-d') }}">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filtrar</button>
                    <a href="{{ route('cancelaciones.index') }}" class="btn btn-secondary">Hoy</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Lista por cancha -->
    @if($partidosPorCancha->count() > 0)
        @foreach($canchas as $cancha)
            @php
                $partidosCancha = $partidosPorCancha->get($cancha->id, collect());
            @endphp
            
            @if($partidosCancha->count() > 0)
                <div class="card mb-4">
                    <div class="card-header bg-warning">
                        <h5 class="mb-0">{{ $cancha->nombre }}</h5>
                        <small class="text-muted">{{ $cancha->ubicacion }}</small>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Hora</th>
                                        <th>Local</th>
                                        <th>Visitante</th>
                                        <th>Categoría</th>
                                        <th>Estado</th>
                                        <th>Motivo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($partidosCancha as $partido)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($partido->hora)->format('H:i') }}</td>
                                            <td><strong>{{ $partido->local->nombre }}</strong></td>
                                            <td><strong>{{ $partido->visitante->nombre }}</strong></td>
                                            <td>{{ $partido->categoria->nombre }}</td>
                                            <td>
                                                @php
                                                    $badgeClass = match($partido->estado) {
                                                        'cancelado_clima' => 'bg-danger',
                                                        'en_evaluacion' => 'bg-warning',
                                                        'reprogramado' => 'bg-info',
                                                        default => 'bg-secondary'
                                                    };
                                                @endphp
                                                <span class="badge {{ $badgeClass }}">{{ ucfirst(str_replace('_', ' ', $partido->estado)) }}</span>
                                            </td>
                                            <td>{{ $partido->motivo ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    @else
        <div class="alert alert-info">
            No hay partidos cancelados, reprogramados o en evaluación para la fecha seleccionada.
        </div>
    @endif
</div>
@endsection

