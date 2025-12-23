@extends(auth()->check() && auth()->user()->isDT() ? 'layouts.app' : 'layouts.public')

@section('title', 'Cargar Descargo')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h3 class="mb-0">Cargar Descargo</h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h5>Información del Reclamo</h5>
                        <p class="mb-1"><strong>Partido:</strong> {{ $reclamo->partido->local->nombre }} vs {{ $reclamo->partido->visitante->nombre }}</p>
                        <p class="mb-1"><strong>Fecha:</strong> {{ $reclamo->partido->fecha->format('d/m/Y') }}</p>
                        <p class="mb-1"><strong>Tipo:</strong> {{ $reclamo->tipo }}</p>
                        <p class="mb-1"><strong>Descripción del Reclamo:</strong></p>
                        <p class="text-muted">{{ Str::limit($reclamo->descripcion, 200) }}</p>
                    </div>

                    <hr>

                    <form action="{{ route('reclamos.store-descargo', $reclamo) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción del Descargo <span class="text-danger">*</span></label>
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
                            <button type="submit" class="btn btn-info">Enviar Descargo</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


