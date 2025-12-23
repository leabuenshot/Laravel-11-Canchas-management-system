@extends('layouts.public')

@section('title', 'Inicio')

@section('content')
@if(isset($alertaClima) && $alertaClima)
    <div class="alert alert-warning alert-dismissible fade show mb-0" role="alert">
        <div class="container">
            <div class="d-flex align-items-center">
                <strong><i class="bi bi-exclamation-triangle-fill me-2"></i>Alerta de Clima:</strong>
                <span class="ms-2">{{ $alertaClima->texto }}</span>
                <a href="{{ route('cancelaciones.index') }}" class="btn btn-sm btn-outline-dark ms-auto me-2">
                    Ver Cancelaciones
                </a>
            </div>
        </div>
    </div>
@endif

<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <div class="jumbotron bg-light p-5 rounded mb-4">
                <h1 class="display-4">Bienvenido</h1>
                <p class="lead">Sistema de gestión de canchas</p>
                <hr class="my-4">
                <p>Esta es la página pública del sistema.</p>
                @auth
                    <p class="mb-0">Has iniciado sesión como: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})</p>
                @else
                    <a class="btn btn-primary btn-lg" href="{{ route('login') }}" role="button">Iniciar Sesión</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Enlaces rápidos -->
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-calendar-event"></i> Cancelaciones</h5>
                    <p class="card-text">Consulta los partidos cancelados o reprogramados por clima.</p>
                    <a href="{{ route('cancelaciones.index') }}" class="btn btn-outline-primary">Ver Cancelaciones</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-plus-circle"></i> Sumar Equipo</h5>
                    <p class="card-text">Solicita el alta de tu equipo en el torneo.</p>
                    <a href="{{ route('solicitud-equipo.create') }}" class="btn btn-outline-primary">Solicitar Alta</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Navegación por categorías -->
    @if($categorias->count() > 0)
    <div class="row" id="categorias">
        <div class="col-12">
            <h3 class="mb-4">Categorías</h3>
            <div class="row">
                @foreach($categorias as $categoria)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">{{ $categoria->nombre }}</h5>
                            <small>{{ $categoria->torneo->nombre }}</small>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('fixture.index', $categoria->id) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-calendar3"></i> Fixture
                                </a>
                                <a href="{{ route('resultados.index', $categoria->id) }}" class="btn btn-outline-success btn-sm">
                                    <i class="bi bi-trophy"></i> Resultados
                                </a>
                                <a href="{{ route('tabla-posiciones.index', $categoria->id) }}" class="btn btn-outline-info btn-sm">
                                    <i class="bi bi-table"></i> Tabla de Posiciones
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @else
    <div class="row">
        <div class="col-12">
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No hay categorías disponibles en este momento.
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

