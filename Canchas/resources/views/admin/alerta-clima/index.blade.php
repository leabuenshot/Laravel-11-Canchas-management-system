@extends('layouts.admin')

@section('title', 'Alertas de Clima')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Alertas de Clima</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.alerta-clima.create') }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-plus-circle"></i> Nueva Alerta
        </a>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Texto</th>
                <th>Actualizado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($alertas as $alerta)
                <tr>
                    <td>{{ $alerta->id }}</td>
                    <td>{{ $alerta->fecha->format('d/m/Y') }}</td>
                    <td>
                        @if($alerta->activo)
                            <span class="badge bg-success">Activa</span>
                        @else
                            <span class="badge bg-secondary">Inactiva</span>
                        @endif
                    </td>
                    <td>{{ Str::limit($alerta->texto, 100) }}</td>
                    <td>{{ $alerta->updated_at ? $alerta->updated_at->format('d/m/Y H:i') : '-' }}</td>
                    <td>
                        <div class="btn-group btn-group-sm" role="group">
                            <a href="{{ route('admin.alerta-clima.edit', $alerta) }}" class="btn btn-outline-primary">
                                Editar
                            </a>
                            <form action="{{ route('admin.alerta-clima.destroy', $alerta) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar esta alerta?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No hay alertas de clima registradas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {{ $alertas->links() }}
</div>
@endsection

