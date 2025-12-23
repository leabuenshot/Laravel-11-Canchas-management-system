@extends(auth()->check() && auth()->user()->isDT() ? 'layouts.app' : 'layouts.public')

@section('title', 'Detalle de Reclamo')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Detalle de Reclamo</h1>
            <a href="{{ route('reclamos.mis-reclamos') }}" class="btn btn-sm btn-outline-secondary mb-3">Volver</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Información del Partido</h5>
                </div>
                <div class="card-body">
                    <p><strong>Fecha:</strong> {{ $reclamo->partido->fecha->format('d/m/Y') }}</p>
                    <p><strong>Hora:</strong> {{ \Carbon\Carbon::parse($reclamo->partido->hora)->format('H:i') }}</p>
                    <p><strong>Local:</strong> {{ $reclamo->partido->local->nombre }}</p>
                    <p><strong>Visitante:</strong> {{ $reclamo->partido->visitante->nombre }}</p>
                    <p><strong>Categoría:</strong> {{ $reclamo->partido->categoria->nombre }}</p>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Información del Reclamo</h5>
                </div>
                <div class="card-body">
                    <p><strong>Tipo:</strong> {{ $reclamo->tipo }}</p>
                    <p><strong>Estado:</strong> 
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
                    </p>
                    <p><strong>Descripción:</strong></p>
                    <p>{{ $reclamo->descripcion }}</p>
                    @if($reclamo->evidencia_url)
                        <p><strong>Evidencia:</strong> <a href="{{ $reclamo->evidencia_url }}" target="_blank">{{ $reclamo->evidencia_url }}</a></p>
                    @endif
                    <p><strong>Creado por:</strong> {{ $reclamo->creadoPor->name }}</p>
                    <p><strong>Fecha:</strong> {{ $reclamo->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            @if($reclamo->descargos->count() > 0)
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">Descargos</h5>
                    </div>
                    <div class="card-body">
                        @foreach($reclamo->descargos as $descargo)
                            <div class="border-bottom pb-3 mb-3">
                                <p><strong>Usuario:</strong> {{ $descargo->user->name }}</p>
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
        </div>
    </div>
</div>
@endsection


