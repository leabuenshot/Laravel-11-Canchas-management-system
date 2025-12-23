@extends('layouts.admin')

@section('title', 'Partidos')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Partidos</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.partidos.create') }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-plus-circle"></i> Nuevo Partido
        </a>
    </div>
</div>

<!-- Filtros -->
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.partidos.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="torneo_id" class="form-label">Torneo</label>
                <select class="form-select" id="torneo_id" name="torneo_id">
                    <option value="">Todos</option>
                    @foreach($torneos as $torneo)
                        <option value="{{ $torneo->id }}" {{ request('torneo_id') == $torneo->id ? 'selected' : '' }}>
                            {{ $torneo->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="categoria_id" class="form-label">Categoría</label>
                <select class="form-select" id="categoria_id" name="categoria_id">
                    <option value="">Todas</option>
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}" {{ request('categoria_id') == $categoria->id ? 'selected' : '' }}>
                            {{ $categoria->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="estado" class="form-label">Estado</label>
                <select class="form-select" id="estado" name="estado">
                    <option value="">Todos</option>
                    <option value="programado" {{ request('estado') == 'programado' ? 'selected' : '' }}>Programado</option>
                    <option value="finalizado" {{ request('estado') == 'finalizado' ? 'selected' : '' }}>Finalizado</option>
                    <option value="reprogramado" {{ request('estado') == 'reprogramado' ? 'selected' : '' }}>Reprogramado</option>
                    <option value="suspendido" {{ request('estado') == 'suspendido' ? 'selected' : '' }}>Suspendido</option>
                    <option value="cancelado_clima" {{ request('estado') == 'cancelado_clima' ? 'selected' : '' }}>Cancelado Clima</option>
                    <option value="en_evaluacion" {{ request('estado') == 'en_evaluacion' ? 'selected' : '' }}>En Evaluación</option>
                    <option value="cambio_cancha" {{ request('estado') == 'cambio_cancha' ? 'selected' : '' }}>Cambio Cancha</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="fecha_desde" class="form-label">Desde</label>
                <input type="date" class="form-control" id="fecha_desde" name="fecha_desde" value="{{ request('fecha_desde') }}">
            </div>
            <div class="col-md-2">
                <label for="fecha_hasta" class="form-label">Hasta</label>
                <input type="date" class="form-control" id="fecha_hasta" name="fecha_hasta" value="{{ request('fecha_hasta') }}">
            </div>
            <div class="col-md-12">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="{{ route('admin.partidos.index') }}" class="btn btn-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Local</th>
                <th>Visitante</th>
                <th>Resultado</th>
                <th>Cancha</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($partidos as $partido)
                <tr>
                    <td>{{ $partido->fecha->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($partido->hora)->format('H:i') }}</td>
                    <td>{{ $partido->local->nombre }}</td>
                    <td>{{ $partido->visitante->nombre }}</td>
                    <td>
                        @if($partido->goles_local !== null && $partido->goles_visitante !== null)
                            <strong>{{ $partido->goles_local }} - {{ $partido->goles_visitante }}</strong>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $partido->cancha->nombre }}</td>
                    <td>
                        @php
                            $badgeClass = match($partido->estado) {
                                'finalizado' => 'bg-success',
                                'programado' => 'bg-primary',
                                'reprogramado' => 'bg-info',
                                'suspendido' => 'bg-warning',
                                'cancelado_clima' => 'bg-danger',
                                'en_evaluacion' => 'bg-secondary',
                                'cambio_cancha' => 'bg-info',
                                default => 'bg-secondary'
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ ucfirst(str_replace('_', ' ', $partido->estado)) }}</span>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm" role="group">
                            <a href="{{ route('admin.partidos.edit', $partido) }}" class="btn btn-outline-primary">Editar</a>
                            @if($partido->estado !== 'finalizado')
                                <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalCargarResultado{{ $partido->id }}">
                                    Cargar Resultado
                                </button>
                            @endif
                            <form action="{{ route('admin.partidos.destroy', $partido) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este partido?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>

                <!-- Modal Cargar Resultado -->
                <div class="modal fade" id="modalCargarResultado{{ $partido->id }}" tabindex="-1" aria-labelledby="modalCargarResultadoLabel{{ $partido->id }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('admin.partidos.cargar-resultado', $partido) }}" method="POST">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalCargarResultadoLabel{{ $partido->id }}">Cargar Resultado</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label"><strong>{{ $partido->local->nombre }}</strong></label>
                                        <input type="number" class="form-control" name="goles_local" min="0" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label"><strong>{{ $partido->visitante->nombre }}</strong></label>
                                        <input type="number" class="form-control" name="goles_visitante" min="0" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                    <button type="submit" class="btn btn-primary">Guardar Resultado</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No hay partidos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {{ $partidos->links() }}
</div>
@endsection

