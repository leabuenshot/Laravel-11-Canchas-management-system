@extends('layouts.admin')

@section('title', 'Editar Alerta de Clima')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Editar Alerta de Clima</h1>
    <a href="{{ route('admin.alerta-clima.index') }}" class="btn btn-sm btn-outline-secondary">Volver</a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.alerta-clima.update', $alertaClima) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="fecha" class="form-label">Fecha <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('fecha') is-invalid @enderror" id="fecha" name="fecha" value="{{ old('fecha', $alertaClima->fecha->format('Y-m-d')) }}" required>
                        @error('fecha')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="activo" name="activo" value="1" {{ old('activo', $alertaClima->activo) ? 'checked' : '' }}>
                            <label class="form-check-label" for="activo">
                                Activa
                            </label>
                        </div>
                        <small class="form-text text-muted">Las alertas activas se mostrarán en la página principal si la fecha coincide con hoy.</small>
                    </div>

                    <div class="mb-3">
                        <label for="texto" class="form-label">Texto de la Alerta <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('texto') is-invalid @enderror" id="texto" name="texto" rows="5" required>{{ old('texto', $alertaClima->texto) }}</textarea>
                        @error('texto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Máximo 1000 caracteres.</small>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('admin.alerta-clima.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

