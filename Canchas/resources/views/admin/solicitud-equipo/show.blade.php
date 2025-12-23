@extends('layouts.admin')

@section('title', 'Detalle de Solicitud')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Detalle de Solicitud</h1>
    <a href="{{ route('admin.solicitud-equipo.index') }}" class="btn btn-sm btn-outline-secondary">Volver</a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Información del Equipo</h5>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">Nombre del Equipo:</dt>
                    <dd class="col-sm-8">{{ $solicitudEquipo->nombre }}</dd>

                    <dt class="col-sm-4">Categoría:</dt>
                    <dd class="col-sm-8">{{ $solicitudEquipo->categoria->nombre }}</dd>

                    <dt class="col-sm-4">Torneo:</dt>
                    <dd class="col-sm-8">{{ $solicitudEquipo->torneo->nombre }}</dd>

                    <dt class="col-sm-4">Estado:</dt>
                    <dd class="col-sm-8">
                        @php
                            $badgeClass = match($solicitudEquipo->estado) {
                                'pendiente' => 'bg-warning',
                                'aprobada' => 'bg-success',
                                'lista_espera' => 'bg-info',
                                'rechazada' => 'bg-danger',
                                default => 'bg-secondary'
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ ucfirst(str_replace('_', ' ', $solicitudEquipo->estado)) }}</span>
                    </dd>

                    <dt class="col-sm-4">Responsable:</dt>
                    <dd class="col-sm-8">{{ $solicitudEquipo->responsable_nombre }}</dd>

                    <dt class="col-sm-4">Contacto:</dt>
                    <dd class="col-sm-8">{{ $solicitudEquipo->contacto }}</dd>

                    @if($solicitudEquipo->color1 || $solicitudEquipo->color2)
                        <dt class="col-sm-4">Colores:</dt>
                        <dd class="col-sm-8">
                            @if($solicitudEquipo->color1)
                                <span class="badge" style="background-color: {{ $solicitudEquipo->color1 }}; color: {{ $solicitudEquipo->color2 ?? '#fff' }};">
                                    {{ $solicitudEquipo->color1 }}
                                </span>
                            @endif
                            @if($solicitudEquipo->color2)
                                <span class="badge ms-2" style="background-color: {{ $solicitudEquipo->color2 }};">
                                    {{ $solicitudEquipo->color2 }}
                                </span>
                            @endif
                        </dd>
                    @endif

                    @if($solicitudEquipo->logo_url)
                        <dt class="col-sm-4">Logo:</dt>
                        <dd class="col-sm-8">
                            <a href="{{ $solicitudEquipo->logo_url }}" target="_blank">{{ $solicitudEquipo->logo_url }}</a>
                        </dd>
                    @endif

                    @if($solicitudEquipo->comentario)
                        <dt class="col-sm-4">Comentario:</dt>
                        <dd class="col-sm-8">{{ $solicitudEquipo->comentario }}</dd>
                    @endif

                    @if($solicitudEquipo->motivo_rechazo)
                        <dt class="col-sm-4">Motivo de Rechazo:</dt>
                        <dd class="col-sm-8 text-danger">{{ $solicitudEquipo->motivo_rechazo }}</dd>
                    @endif

                    @if($solicitudEquipo->fecha_ingreso)
                        <dt class="col-sm-4">Fecha de Ingreso:</dt>
                        <dd class="col-sm-8">{{ $solicitudEquipo->fecha_ingreso->format('d/m/Y') }}</dd>
                    @endif

                    @if($solicitudEquipo->modo_ingreso)
                        <dt class="col-sm-4">Modo de Ingreso:</dt>
                        <dd class="col-sm-8">{{ ucfirst(str_replace('_', ' ', $solicitudEquipo->modo_ingreso)) }}</dd>
                    @endif

                    <dt class="col-sm-4">Fecha de Solicitud:</dt>
                    <dd class="col-sm-8">{{ $solicitudEquipo->created_at->format('d/m/Y H:i') }}</dd>
                </dl>
            </div>
        </div>

        @if($solicitudEquipo->estado === 'pendiente')
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Acciones</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Aprobar -->
                        <div class="col-md-6">
                            <button type="button" class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#modalAprobar">
                                Aprobar
                            </button>
                        </div>

                        <!-- Lista de Espera -->
                        <div class="col-md-6">
                            <form action="{{ route('admin.solicitud-equipo.lista-espera', $solicitudEquipo) }}" method="POST" class="d-inline w-100" onsubmit="return confirm('¿Poner esta solicitud en lista de espera?');">
                                @csrf
                                <button type="submit" class="btn btn-info w-100">Lista de Espera</button>
                            </form>
                        </div>

                        <!-- Rechazar -->
                        <div class="col-md-12">
                            <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#modalRechazar">
                                Rechazar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Modal Aprobar -->
<div class="modal fade" id="modalAprobar" tabindex="-1" aria-labelledby="modalAprobarLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.solicitud-equipo.aprobar', $solicitudEquipo) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalAprobarLabel">Aprobar Solicitud</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Se creará el equipo <strong>{{ $solicitudEquipo->nombre }}</strong> en la categoría <strong>{{ $solicitudEquipo->categoria->nombre }}</strong>.</p>

                    <div class="mb-3">
                        <label for="fecha_ingreso" class="form-label">Fecha de Ingreso <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('fecha_ingreso') is-invalid @enderror" id="fecha_ingreso" name="fecha_ingreso" value="{{ old('fecha_ingreso', date('Y-m-d')) }}" required>
                        @error('fecha_ingreso')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="modo_ingreso" class="form-label">Modo de Ingreso <span class="text-danger">*</span></label>
                        <select class="form-select @error('modo_ingreso') is-invalid @enderror" id="modo_ingreso" name="modo_ingreso" required>
                            <option value="">Seleccione un modo</option>
                            <option value="al_finalizar_rueda" {{ old('modo_ingreso') == 'al_finalizar_rueda' ? 'selected' : '' }}>Al Finalizar Rueda</option>
                            <option value="invitado_sin_puntos" {{ old('modo_ingreso') == 'invitado_sin_puntos' ? 'selected' : '' }}>Invitado Sin Puntos</option>
                            <option value="compite_desde_fecha" {{ old('modo_ingreso') == 'compite_desde_fecha' ? 'selected' : '' }}>Compite Desde Fecha</option>
                        </select>
                        @error('modo_ingreso')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Aprobar y Crear Equipo</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Rechazar -->
<div class="modal fade" id="modalRechazar" tabindex="-1" aria-labelledby="modalRechazarLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.solicitud-equipo.rechazar', $solicitudEquipo) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalRechazarLabel">Rechazar Solicitud</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>¿Está seguro de rechazar la solicitud de <strong>{{ $solicitudEquipo->nombre }}</strong>?</p>

                    <div class="mb-3">
                        <label for="motivo_rechazo" class="form-label">Motivo del Rechazo <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('motivo_rechazo') is-invalid @enderror" id="motivo_rechazo" name="motivo_rechazo" rows="3" required>{{ old('motivo_rechazo') }}</textarea>
                        @error('motivo_rechazo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Rechazar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

