@extends('layouts.admin')

@section('title', 'Solicitudes de Equipos')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Solicitudes de Equipos</h1>
</div>

<!-- Filtros -->
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.solicitud-equipo.index') }}" class="row g-3">
            <div class="col-md-4">
                <label for="estado" class="form-label">Estado</label>
                <select class="form-select" id="estado" name="estado">
                    <option value="">Todos</option>
                    <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="aprobada" {{ request('estado') == 'aprobada' ? 'selected' : '' }}>Aprobada</option>
                    <option value="lista_espera" {{ request('estado') == 'lista_espera' ? 'selected' : '' }}>Lista de Espera</option>
                    <option value="rechazada" {{ request('estado') == 'rechazada' ? 'selected' : '' }}>Rechazada</option>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">Filtrar</button>
                <a href="{{ route('admin.solicitud-equipo.index') }}" class="btn btn-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Equipo</th>
                <th>Categoría</th>
                <th>Torneo</th>
                <th>Responsable</th>
                <th>Contacto</th>
                <th>Estado</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($solicitudes as $solicitud)
                <tr>
                    <td>{{ $solicitud->id }}</td>
                    <td>{{ $solicitud->nombre }}</td>
                    <td>{{ $solicitud->categoria->nombre }}</td>
                    <td>{{ $solicitud->torneo->nombre }}</td>
                    <td>{{ $solicitud->responsable_nombre }}</td>
                    <td>{{ $solicitud->contacto }}</td>
                    <td>
                        @php
                            $badgeClass = match($solicitud->estado) {
                                'pendiente' => 'bg-warning',
                                'aprobada' => 'bg-success',
                                'lista_espera' => 'bg-info',
                                'rechazada' => 'bg-danger',
                                default => 'bg-secondary'
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ ucfirst(str_replace('_', ' ', $solicitud->estado)) }}</span>
                    </td>
                    <td>{{ $solicitud->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('admin.solicitud-equipo.show', $solicitud) }}" class="btn btn-sm btn-outline-primary">
                            Ver Detalle
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">No hay solicitudes registradas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {{ $solicitudes->links() }}
</div>
@endsection

