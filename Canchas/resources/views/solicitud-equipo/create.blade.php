@extends('layouts.public')

@section('title', 'Sumar Equipo')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Solicitud de Alta de Equipo</h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('solicitud-equipo.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="nombre_equipo" class="form-label">Nombre del Equipo <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nombre_equipo') is-invalid @enderror" id="nombre_equipo" name="nombre_equipo" value="{{ old('nombre_equipo') }}" required>
                            @error('nombre_equipo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="categoria_id" class="form-label">Categoría <span class="text-danger">*</span></label>
                            <select class="form-select @error('categoria_id') is-invalid @enderror" id="categoria_id" name="categoria_id" required>
                                <option value="">Seleccione una categoría</option>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                                        {{ $categoria->nombre }} - {{ $categoria->torneo->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('categoria_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="responsable_nombre" class="form-label">Nombre del Responsable <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('responsable_nombre') is-invalid @enderror" id="responsable_nombre" name="responsable_nombre" value="{{ old('responsable_nombre') }}" required>
                            @error('responsable_nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="responsable_contacto" class="form-label">Contacto del Responsable <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('responsable_contacto') is-invalid @enderror" id="responsable_contacto" name="responsable_contacto" value="{{ old('responsable_contacto') }}" placeholder="Teléfono o email" required>
                            @error('responsable_contacto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="colores" class="form-label">Colores del Equipo</label>
                            <input type="text" class="form-control @error('colores') is-invalid @enderror" id="colores" name="colores" value="{{ old('colores') }}" placeholder="Ej: #FF0000, #FFFFFF o Rojo, Blanco">
                            @error('colores')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Formato: color1,color2 (separados por coma)</small>
                        </div>

                        <div class="mb-3">
                            <label for="logo_url" class="form-label">URL del Logo (opcional)</label>
                            <input type="url" class="form-control @error('logo_url') is-invalid @enderror" id="logo_url" name="logo_url" value="{{ old('logo_url') }}" placeholder="https://ejemplo.com/logo.png">
                            @error('logo_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="comentario" class="form-label">Comentario (opcional)</label>
                            <textarea class="form-control @error('comentario') is-invalid @enderror" id="comentario" name="comentario" rows="4">{{ old('comentario') }}</textarea>
                            @error('comentario')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-primary">Enviar Solicitud</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

