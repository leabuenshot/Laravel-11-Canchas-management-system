@extends('layouts.admin')

@section('title', 'Torneos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-trophy"></i> Torneos</h2>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Temporada</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($torneos as $torneo)
                        <tr>
                            <td>{{ $torneo->id }}</td>
                            <td>{{ $torneo->nombre }}</td>
                            <td>{{ $torneo->temporada }}</td>
                            <td>
                                <span class="badge bg-{{ $torneo->activo ? 'success' : 'secondary' }}">
                                    {{ $torneo->activo ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td>
                                <a href="#" class="btn btn-sm btn-outline-primary">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No hay torneos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $torneos->links() }}
        </div>
    </div>
</div>
@endsection

