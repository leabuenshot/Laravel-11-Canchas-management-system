@extends('layouts.admin')

@section('title', 'Reclamos')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Reclamos</h1>
</div>

<!-- Filtros -->
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.reclamos.index') }}" class="row g-3">
            <div class="col-md-4">
                <label for="estado" class="form-label">Estado</label>
                <select class="form-select" id="estado" name="estado">
                    <option value="">Todos</option>
                    <option value="ingresado" {{ request('estado') == 'ingresado' ? 'selected' : '' }}>Ingresado</option>
                    <option value="en_revision" {{ request('estado') == 'en_revision' ? 'selected' : '' }}>En Revisión</option>
                    <option value="solicitar_descargo" {{ request('estado') == 'solicitar_descargo' ? 'selected' : '' }}>Solicitar Descargo</option>
                    <option value="resuelto" {{ request('estado') == 'resuelto' ? 'selected' : '' }}>Resuelto</option>
                    <option value="cerrado" {{ request('estado') == 'cerrado' ? 'selected' : '' }}>Cerrado</option>
                    <option value="apelacion" {{ request('estado') == 'apelacion' ? 'selected' : '' }}>Apelación</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="tipo" class="form-label">Tipo</label>
                <input type="text" class="form-control" id="tipo" name="tipo" value="{{ request('tipo') }}" placeholder="Filtrar por tipo">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">Filtrar</button>
                <a href="{{ route('admin.reclamos.index') }}" class="btn btn-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Partido</th>
                <th>Tipo</th>
                <th>Creado por</th>
                <th>Estado</th>
                <th>Descargos</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reclamos as $reclamo)
                <tr>
                    <td>{{ $reclamo->id }}</td>
                    <td>
                        {{ $reclamo->partido->local->nombre }} vs {{ $reclamo->partido->visitante->nombre }}<br>
                        <small class="text-muted">{{ $reclamo->partido->fecha->format('d/m/Y') }}</small>
                    </td>
                    <td>{{ $reclamo->tipo }}</td>
                    <td>{{ $reclamo->creadoPor->name }}</td>
                    <td>
                        @php
                            $badgeClass = match($reclamo->estado) {
                                'ingresado' => 'bg-secondary',
                                'en_revision' => 'bg-primary',
                                'solicitar_descargo' => 'bg-warning',
                                'resuelto' => 'bg-success',
                                'cerrado' => 'bg-dark',
                                'apelacion' => 'bg-info',
                                default => 'bg-secondary'
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ ucfirst(str_replace('_', ' ', $reclamo->estado)) }}</span>
                    </td>
                    <td>{{ $reclamo->descargos->count() }}</td>
                    <td>{{ $reclamo->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('admin.reclamos.show', $reclamo) }}" class="btn btn-sm btn-outline-primary">
                            Ver Detalle
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No hay reclamos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {{ $reclamos->links() }}
</div>
@endsection


