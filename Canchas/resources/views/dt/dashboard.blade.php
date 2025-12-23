@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 mb-0">Panel DT</h1>
        <p class="text-muted">Bienvenido, {{ auth()->user()->name }}</p>
    </div>
</div>

@if(!$equipo)
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle"></i> No tienes un equipo asignado. Contacta con la administración.
    </div>
@else
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-calendar-check"></i> Partidos Jugados</h5>
                    <h2 class="text-primary">{{ $stats['partidos_jugados'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-calendar-event"></i> Partidos Pendientes</h5>
                    <h2 class="text-warning">{{ $stats['partidos_pendientes'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-exclamation-triangle"></i> Reclamos Activos</h5>
                    <h2 class="text-danger">{{ $stats['reclamos_activos'] }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-people"></i> Mi Equipo</h5>
                </div>
                <div class="card-body">
                    <h4>{{ $equipo->nombre }}</h4>
                    <p class="text-muted mb-2">
                        <strong>Categoría:</strong> {{ $equipo->categoria->nombre }}<br>
                        <strong>Torneo:</strong> {{ $equipo->categoria->torneo->nombre }}
                    </p>
                    <a href="{{ route('dt.mi-equipo') }}" class="btn btn-primary">
                        <i class="bi bi-eye"></i> Ver Detalles
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-lightning"></i> Acciones Rápidas</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('reclamos.mis-reclamos') }}" class="btn btn-outline-primary">
                            <i class="bi bi-exclamation-triangle"></i> Mis Reclamos
                        </a>
                        <a href="{{ route('home') }}#categorias" class="btn btn-outline-info">
                            <i class="bi bi-calendar3"></i> Ver Fixture
                        </a>
                        <a href="{{ route('cancelaciones.index') }}" class="btn btn-outline-warning">
                            <i class="bi bi-cloud-rain"></i> Cancelaciones
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

