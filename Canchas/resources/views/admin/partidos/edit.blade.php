@extends('layouts.admin')

@section('title', 'Editar Partido')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Editar Partido</h1>
    <a href="{{ route('admin.partidos.index') }}" class="btn btn-sm btn-outline-secondary">Volver</a>
</div>

<div class="row">
    <div class="col-md-10">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.partidos.update', $partido) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="torneo_id" class="form-label">Torneo <span class="text-danger">*</span></label>
                                <select class="form-select @error('torneo_id') is-invalid @enderror" id="torneo_id" name="torneo_id" required>
                                    <option value="">Seleccione un torneo</option>
                                    @foreach($torneos as $torneo)
                                        <option value="{{ $torneo->id }}" {{ (old('torneo_id', $partido->torneo_id) == $torneo->id) ? 'selected' : '' }}>
                                            {{ $torneo->nombre }} ({{ $torneo->temporada }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('torneo_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="categoria_id" class="form-label">Categoría <span class="text-danger">*</span></label>
                                <select class="form-select @error('categoria_id') is-invalid @enderror" id="categoria_id" name="categoria_id" required>
                                    <option value="">Seleccione una categoría</option>
                                    @foreach($categorias as $categoria)
                                        <option value="{{ $categoria->id }}" {{ (old('categoria_id', $partido->categoria_id) == $categoria->id) ? 'selected' : '' }}>
                                            {{ $categoria->nombre }} - {{ $categoria->torneo->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('categoria_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="fecha" class="form-label">Fecha <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('fecha') is-invalid @enderror" id="fecha" name="fecha" value="{{ old('fecha', $partido->fecha->format('Y-m-d')) }}" required>
                                @error('fecha')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="hora" class="form-label">Hora <span class="text-danger">*</span></label>
                                <input type="time" class="form-control @error('hora') is-invalid @enderror" id="hora" name="hora" value="{{ old('hora', \Carbon\Carbon::parse($partido->hora)->format('H:i')) }}" required>
                                @error('hora')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="cancha_id" class="form-label">Cancha <span class="text-danger">*</span></label>
                                <select class="form-select @error('cancha_id') is-invalid @enderror" id="cancha_id" name="cancha_id" required>
                                    <option value="">Seleccione una cancha</option>
                                    @foreach($canchas as $cancha)
                                        <option value="{{ $cancha->id }}" {{ (old('cancha_id', $partido->cancha_id) == $cancha->id) ? 'selected' : '' }}>
                                            {{ $cancha->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('cancha_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="local_id" class="form-label">Equipo Local <span class="text-danger">*</span></label>
                                <select class="form-select @error('local_id') is-invalid @enderror" id="local_id" name="local_id" required>
                                    <option value="">Seleccione un equipo</option>
                                    @foreach($equipos as $equipo)
                                        <option value="{{ $equipo->id }}" {{ (old('local_id', $partido->local_id) == $equipo->id) ? 'selected' : '' }}>
                                            {{ $equipo->nombre }} ({{ $equipo->categoria->nombre }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('local_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="visitante_id" class="form-label">Equipo Visitante <span class="text-danger">*</span></label>
                                <select class="form-select @error('visitante_id') is-invalid @enderror" id="visitante_id" name="visitante_id" required>
                                    <option value="">Seleccione un equipo</option>
                                    @foreach($equipos as $equipo)
                                        <option value="{{ $equipo->id }}" {{ (old('visitante_id', $partido->visitante_id) == $equipo->id) ? 'selected' : '' }}>
                                            {{ $equipo->nombre }} ({{ $equipo->categoria->nombre }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('visitante_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="estado" class="form-label">Estado <span class="text-danger">*</span></label>
                                <select class="form-select @error('estado') is-invalid @enderror" id="estado" name="estado" required>
                                    <option value="programado" {{ old('estado', $partido->estado) == 'programado' ? 'selected' : '' }}>Programado</option>
                                    <option value="finalizado" {{ old('estado', $partido->estado) == 'finalizado' ? 'selected' : '' }}>Finalizado</option>
                                    <option value="reprogramado" {{ old('estado', $partido->estado) == 'reprogramado' ? 'selected' : '' }}>Reprogramado</option>
                                    <option value="suspendido" {{ old('estado', $partido->estado) == 'suspendido' ? 'selected' : '' }}>Suspendido</option>
                                    <option value="cancelado_clima" {{ old('estado', $partido->estado) == 'cancelado_clima' ? 'selected' : '' }}>Cancelado Clima</option>
                                    <option value="en_evaluacion" {{ old('estado', $partido->estado) == 'en_evaluacion' ? 'selected' : '' }}>En Evaluación</option>
                                    <option value="cambio_cancha" {{ old('estado', $partido->estado) == 'cambio_cancha' ? 'selected' : '' }}>Cambio Cancha</option>
                                </select>
                                @error('estado')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="fixture_version" class="form-label">Versión Fixture</label>
                                <input type="number" class="form-control @error('fixture_version') is-invalid @enderror" id="fixture_version" name="fixture_version" value="{{ old('fixture_version', $partido->fixture_version) }}" min="1">
                                @error('fixture_version')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="motivo" class="form-label">Motivo</label>
                        <textarea class="form-control @error('motivo') is-invalid @enderror" id="motivo" name="motivo" rows="3">{{ old('motivo', $partido->motivo) }}</textarea>
                        @error('motivo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @if($partido->goles_local !== null && $partido->goles_visitante !== null)
                        <div class="alert alert-info">
                            <strong>Resultado actual:</strong> {{ $partido->local->nombre }} {{ $partido->goles_local }} - {{ $partido->goles_visitante }} {{ $partido->visitante->nombre }}
                        </div>
                    @endif

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('admin.partidos.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

