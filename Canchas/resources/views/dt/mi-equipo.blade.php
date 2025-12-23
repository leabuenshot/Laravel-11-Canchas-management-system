@extends('layouts.app')

@section('title', 'Mi Equipo')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 mb-0">{{ $equipo->nombre }}</h1>
        <p class="text-muted">{{ $equipo->categoria->nombre }} - {{ $equipo->categoria->torneo->nombre }}</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Información del Equipo</h5>
            </div>
            <div class="card-body">
                <p><strong>Estado:</strong> 
                    <span class="badge bg-{{ $equipo->estado === 'activo' ? 'success' : 'secondary' }}">
                        {{ ucfirst($equipo->estado) }}
                    </span>
                </p>
                @if($equipo->color1)
                    <p><strong>Colores:</strong> 
                        <span class="badge" style="background-color: {{ $equipo->color1 }}; color: white;">{{ $equipo->color1 }}</span>
                        @if($equipo->color2)
                            <span class="badge" style="background-color: {{ $equipo->color2 }}; color: white;">{{ $equipo->color2 }}</span>
                        @endif
                    </p>
                @endif
                @if($equipo->logo_url)
                    <p><strong>Logo:</strong> <img src="{{ $equipo->logo_url }}" alt="Logo" style="max-height: 50px;"></p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-calendar-event"></i> Próximos Partidos</h5>
            </div>
            <div class="card-body">
                @if($proximosPartidos->count() > 0)
                    <div class="list-group">
                        @foreach($proximosPartidos as $partido)
                            <div class="list-group-item">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">
                                        {{ $partido->local_id === $equipo->id ? $equipo->nombre : $partido->local->nombre }} 
                                        vs 
                                        {{ $partido->visitante_id === $equipo->id ? $equipo->nombre : $partido->visitante->nombre }}
                                    </h6>
                                </div>
                                <p class="mb-1">
                                    <small class="text-muted">
                                        <i class="bi bi-calendar"></i> {{ \Carbon\Carbon::parse($partido->fecha)->format('d/m/Y') }}
                                        <i class="bi bi-clock ms-2"></i> {{ \Carbon\Carbon::parse($partido->hora)->format('H:i') }}
                                        <i class="bi bi-geo-alt ms-2"></i> {{ $partido->cancha->nombre }}
                                    </small>
                                </p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">No hay partidos programados.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-trophy"></i> Últimos Partidos</h5>
            </div>
            <div class="card-body">
                @if($ultimosPartidos->count() > 0)
                    <div class="list-group">
                        @foreach($ultimosPartidos as $partido)
                            <div class="list-group-item">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">
                                        {{ $partido->local_id === $equipo->id ? $equipo->nombre : $partido->local->nombre }} 
                                        {{ $partido->goles_local }} - {{ $partido->goles_visitante }}
                                        {{ $partido->visitante_id === $equipo->id ? $equipo->nombre : $partido->visitante->nombre }}
                                    </h6>
                                </div>
                                <p class="mb-1">
                                    <small class="text-muted">
                                        <i class="bi bi-calendar"></i> {{ \Carbon\Carbon::parse($partido->fecha)->format('d/m/Y') }}
                                        <i class="bi bi-geo-alt ms-2"></i> {{ $partido->cancha->nombre }}
                                    </small>
                                </p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">No hay partidos finalizados.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

