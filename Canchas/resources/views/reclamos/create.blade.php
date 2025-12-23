@extends(auth()->check() && auth()->user()->isDT() ? 'layouts.app' : 'layouts.public')

@section('title', 'Crear Reclamo')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h3 class="mb-0">Crear Reclamo</h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h5>Información del Partido</h5>
                        <p class="mb-1"><strong>Fecha:</strong> {{ $partido->fecha->format('d/m/Y') }}</p>
                        <p class="mb-1"><strong>Hora:</strong> {{ \Carbon\Carbon::parse($partido->hora)->format('H:i') }}</p>
                        <p class="mb-1"><strong>Local:</strong> {{ $partido->local->nombre }}</p>
                        <p class="mb-1"><strong>Visitante:</strong> {{ $partido->visitante->nombre }}</p>
                        <p class="mb-1"><strong>Categoría:</strong> {{ $partido->categoria->nombre }}</p>
                    </div>

                    <hr>

                    <form action="{{ route('reclamos.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="partido_id" value="{{ $partido->id }}">

                        <div class="mb-3">
                            <label for="tipo" class="form-label">Tipo de Reclamo <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('tipo') is-invalid @enderror" id="tipo" name="tipo" value="{{ old('tipo') }}" placeholder="Ej: Disciplinario, Arbitraje, Infraestructura" required>
                            @error('tipo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('descripcion') is-invalid @enderror" id="descripcion" name="descripcion" rows="6" required>{{ old('descripcion') }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Máximo 2000 caracteres.</small>
                        </div>

                        <div class="mb-3">
                            <label for="evidencia_url" class="form-label">URL de Evidencia (opcional)</label>
                            <input type="url" class="form-control @error('evidencia_url') is-invalid @enderror" id="evidencia_url" name="evidencia_url" value="{{ old('evidencia_url') }}" placeholder="https://ejemplo.com/evidencia.jpg">
                            @error('evidencia_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('reclamos.mis-reclamos') }}" class="btn btn-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-warning">Enviar Reclamo</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


