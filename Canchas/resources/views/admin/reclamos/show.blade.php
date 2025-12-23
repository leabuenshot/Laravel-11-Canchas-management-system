@extends('layouts.admin')

@section('title', 'Detalle de Reclamo')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Detalle de Reclamo #{{ $reclamo->id }}</h1>
    <a href="{{ route('admin.reclamos.index') }}" class="btn btn-sm btn-outline-secondary">Volver</a>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Información del Partido -->
        <div class="card mb-3">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Información del Partido</h5>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">Fecha:</dt>
                    <dd class="col-sm-8">{{ $reclamo->partido->fecha->format('d/m/Y') }}</dd>

                    <dt class="col-sm-4">Hora:</dt>
                    <dd class="col-sm-8">{{ \Carbon\Carbon::parse($reclamo->partido->hora)->format('H:i') }}</dd>

                    <dt class="col-sm-4">Local:</dt>
                    <dd class="col-sm-8">{{ $reclamo->partido->local->nombre }}</dd>

                    <dt class="col-sm-4">Visitante:</dt>
                    <dd class="col-sm-8">{{ $reclamo->partido->visitante->nombre }}</dd>

                    <dt class="col-sm-4">Categoría:</dt>
                    <dd class="col-sm-8">{{ $reclamo->partido->categoria->nombre }}</dd>

                    <dt class="col-sm-4">Torneo:</dt>
                    <dd class="col-sm-8">{{ $reclamo->partido->torneo->nombre }}</dd>
                </dl>
            </div>
        </div>

        <!-- Información del Reclamo -->
        <div class="card mb-3">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Información del Reclamo</h5>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">Tipo:</dt>
                    <dd class="col-sm-8">{{ $reclamo->tipo }}</dd>

                    <dt class="col-sm-4">Estado:</dt>
                    <dd class="col-sm-8">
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
                    </dd>

                    <dt class="col-sm-4">Creado por:</dt>
                    <dd class="col-sm-8">{{ $reclamo->creadoPor->name }} ({{ $reclamo->creadoPor->email }})</dd>

                    <dt class="col-sm-4">Fecha:</dt>
                    <dd class="col-sm-8">{{ $reclamo->created_at->format('d/m/Y H:i') }}</dd>

                    <dt class="col-sm-4">Descripción:</dt>
                    <dd class="col-sm-8">{{ $reclamo->descripcion }}</dd>

                    @if($reclamo->evidencia_url)
                        <dt class="col-sm-4">Evidencia:</dt>
                        <dd class="col-sm-8"><a href="{{ $reclamo->evidencia_url }}" target="_blank">{{ $reclamo->evidencia_url }}</a></dd>
                    @endif
                </dl>
            </div>
        </div>

        <!-- Descargos -->
        @if($reclamo->descargos->count() > 0)
            <div class="card mb-3">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Descargos ({{ $reclamo->descargos->count() }})</h5>
                </div>
                <div class="card-body">
                    @foreach($reclamo->descargos as $descargo)
                        <div class="border-bottom pb-3 mb-3">
                            <p><strong>Usuario:</strong> {{ $descargo->user->name }} ({{ $descargo->user->email }})</p>
                            <p><strong>Fecha:</strong> {{ $descargo->created_at->format('d/m/Y H:i') }}</p>
                            <p><strong>Descripción:</strong></p>
                            <p>{{ $descargo->descripcion }}</p>
                            @if($descargo->evidencia_url)
                                <p><strong>Evidencia:</strong> <a href="{{ $descargo->evidencia_url }}" target="_blank">{{ $descargo->evidencia_url }}</a></p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Acciones Admin -->
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Acciones</h5>
            </div>
            <div class="card-body">
                <!-- Cambiar Estado -->
                <div class="mb-3">
                    <h6>Cambiar Estado</h6>
                    <form action="{{ route('admin.reclamos.cambiar-estado', $reclamo) }}" method="POST" class="d-inline">
                        @csrf
                        <div class="row g-2">
                            <div class="col-md-8">
                                <select class="form-select" name="estado" required>
                                    <option value="ingresado" {{ $reclamo->estado == 'ingresado' ? 'selected' : '' }}>Ingresado</option>
                                    <option value="en_revision" {{ $reclamo->estado == 'en_revision' ? 'selected' : '' }}>En Revisión</option>
                                    <option value="solicitar_descargo" {{ $reclamo->estado == 'solicitar_descargo' ? 'selected' : '' }}>Solicitar Descargo</option>
                                    <option value="resuelto" {{ $reclamo->estado == 'resuelto' ? 'selected' : '' }}>Resuelto</option>
                                    <option value="cerrado" {{ $reclamo->estado == 'cerrado' ? 'selected' : '' }}>Cerrado</option>
                                    <option value="apelacion" {{ $reclamo->estado == 'apelacion' ? 'selected' : '' }}>Apelación</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100">Actualizar Estado</button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Solicitar Descargo -->
                @if($reclamo->estado === 'en_revision')
                    <div class="mb-3">
                        <h6>Solicitar Descargo al Rival</h6>
                        <form action="{{ route('admin.reclamos.solicitar-descargo', $reclamo) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Solicitar descargo al equipo rival?');">
                            @csrf
                            <button type="submit" class="btn btn-warning">Solicitar Descargo</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection


