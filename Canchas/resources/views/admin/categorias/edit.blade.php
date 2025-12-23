@extends('layouts.admin')

@section('title', 'Editar Categoría')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Editar Categoría</h1>
    <a href="{{ route('admin.categorias.index') }}" class="btn btn-sm btn-outline-secondary">Volver</a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.categorias.update', $categoria) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="torneo_id" class="form-label">Torneo <span class="text-danger">*</span></label>
                        <select class="form-select @error('torneo_id') is-invalid @enderror" id="torneo_id" name="torneo_id" required>
                            <option value="">Seleccione un torneo</option>
                            @foreach($torneos as $torneo)
                                <option value="{{ $torneo->id }}" {{ (old('torneo_id', $categoria->torneo_id) == $torneo->id) ? 'selected' : '' }}>
                                    {{ $torneo->nombre }} ({{ $torneo->temporada }})
                                </option>
                            @endforeach
                        </select>
                        @error('torneo_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre" name="nombre" value="{{ old('nombre', $categoria->nombre) }}" required>
                        @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('admin.categorias.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

