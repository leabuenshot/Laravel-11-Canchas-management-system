@extends('layouts.admin')

@section('title', 'Equipos')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Equipos</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.equipos.create') }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-plus-circle"></i> Nuevo Equipo
        </a>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Torneo</th>
                <th>DT</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($equipos as $equipo)
                <tr>
                    <td>{{ $equipo->id }}</td>
                    <td>
                        @if($equipo->color1)
                            <span class="badge" style="background-color: {{ $equipo->color1 }}; color: {{ $equipo->color2 ?? '#fff' }};">
                                {{ $equipo->nombre }}
                            </span>
                        @else
                            {{ $equipo->nombre }}
                        @endif
                    </td>
                    <td>{{ $equipo->categoria->nombre }}</td>
                    <td>{{ $equipo->categoria->torneo->nombre }}</td>
                    <td>{{ $equipo->dt ? $equipo->dt->name : '-' }}</td>
                    <td>
                        @if($equipo->estado === 'activo')
                            <span class="badge bg-success">Activo</span>
                        @elseif($equipo->estado === 'suspendido')
                            <span class="badge bg-warning">Suspendido</span>
                        @else
                            <span class="badge bg-secondary">Retirado</span>
                        @endif
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm" role="group">
                            <a href="{{ route('admin.equipos.edit', $equipo) }}" class="btn btn-outline-primary">
                                Editar
                            </a>
                            <form action="{{ route('admin.equipos.destroy', $equipo) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este equipo?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No hay equipos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {{ $equipos->links() }}
</div>
@endsection

