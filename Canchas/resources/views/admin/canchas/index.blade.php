@extends('layouts.admin')

@section('title', 'Canchas')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Canchas</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.canchas.create') }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-plus-circle"></i> Nueva Cancha
        </a>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Ubicación</th>
                <th>Drenaje</th>
                <th>Estado</th>
                <th>Partidos</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($canchas as $cancha)
                <tr>
                    <td>{{ $cancha->id }}</td>
                    <td>{{ $cancha->nombre }}</td>
                    <td>{{ $cancha->ubicacion }}</td>
                    <td>
                        @if($cancha->drenaje)
                            <span class="badge bg-success">Sí</span>
                        @else
                            <span class="badge bg-secondary">No</span>
                        @endif
                    </td>
                    <td>
                        @if($cancha->activo)
                            <span class="badge bg-success">Activa</span>
                        @else
                            <span class="badge bg-danger">Inactiva</span>
                        @endif
                    </td>
                    <td>{{ $cancha->partidos()->count() }}</td>
                    <td>
                        <div class="btn-group btn-group-sm" role="group">
                            <a href="{{ route('admin.canchas.edit', $cancha) }}" class="btn btn-outline-primary">
                                Editar
                            </a>
                            <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#modalCancelarClima{{ $cancha->id }}">
                                Cancelar por Clima
                            </button>
                            <form action="{{ route('admin.canchas.destroy', $cancha) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar esta cancha?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>

                <!-- Modal Cancelar por Clima -->
                <div class="modal fade" id="modalCancelarClima{{ $cancha->id }}" tabindex="-1" aria-labelledby="modalCancelarClimaLabel{{ $cancha->id }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('admin.canchas.cancelar-clima', $cancha) }}" method="GET">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalCancelarClimaLabel{{ $cancha->id }}">Cancelar Partidos por Clima</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Cancha:</strong> {{ $cancha->nombre }}</p>
                                    <div class="mb-3">
                                        <label for="fecha{{ $cancha->id }}" class="form-label">Fecha <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="fecha{{ $cancha->id }}" name="fecha" value="{{ date('Y-m-d') }}" required>
                                        <small class="form-text text-muted">Se cancelarán todos los partidos de esta cancha en la fecha seleccionada.</small>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                    <button type="submit" class="btn btn-warning" onclick="return confirm('¿Estás seguro de cancelar todos los partidos de esta cancha en la fecha seleccionada?');">
                                        Cancelar Partidos
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No hay canchas registradas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {{ $canchas->links() }}
</div>
@endsection

