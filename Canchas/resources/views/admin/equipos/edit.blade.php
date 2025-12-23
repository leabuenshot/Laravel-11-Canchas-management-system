@extends('layouts.admin')

@section('title', 'Editar Equipo')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Editar Equipo</h1>
    <a href="{{ route('admin.equipos.index') }}" class="btn btn-sm btn-outline-secondary">Volver</a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.equipos.update', $equipo) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="categoria_id" class="form-label">Categoría <span class="text-danger">*</span></label>
                        <select class="form-select @error('categoria_id') is-invalid @enderror" id="categoria_id" name="categoria_id" required>
                            <option value="">Seleccione una categoría</option>
                            @foreach($categorias as $categoria)
                                <option value="{{ $categoria->id }}" {{ (old('categoria_id', $equipo->categoria_id) == $categoria->id) ? 'selected' : '' }}>
                                    {{ $categoria->nombre }} - {{ $categoria->torneo->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('categoria_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre" name="nombre" value="{{ old('nombre', $equipo->nombre) }}" required>
                        @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="color1" class="form-label">Color Principal</label>
                                <input type="color" class="form-control form-control-color @error('color1') is-invalid @enderror" id="color1" name="color1" value="{{ old('color1', $equipo->color1 ?? '#000000') }}">
                                @error('color1')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="color2" class="form-label">Color Secundario</label>
                                <input type="color" class="form-control form-control-color @error('color2') is-invalid @enderror" id="color2" name="color2" value="{{ old('color2', $equipo->color2 ?? '#FFFFFF') }}">
                                @error('color2')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="logo_url" class="form-label">URL del Logo</label>
                        <input type="url" class="form-control @error('logo_url') is-invalid @enderror" id="logo_url" name="logo_url" value="{{ old('logo_url', $equipo->logo_url) }}" placeholder="https://ejemplo.com/logo.png">
                        @error('logo_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="estado" class="form-label">Estado <span class="text-danger">*</span></label>
                        <select class="form-select @error('estado') is-invalid @enderror" id="estado" name="estado" required>
                            <option value="activo" {{ old('estado', $equipo->estado) == 'activo' ? 'selected' : '' }}>Activo</option>
                            <option value="suspendido" {{ old('estado', $equipo->estado) == 'suspendido' ? 'selected' : '' }}>Suspendido</option>
                            <option value="retirado" {{ old('estado', $equipo->estado) == 'retirado' ? 'selected' : '' }}>Retirado</option>
                        </select>
                        @error('estado')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="dt_user_id" class="form-label">Director Técnico</label>
                        <select class="form-select @error('dt_user_id') is-invalid @enderror" id="dt_user_id" name="dt_user_id">
                            <option value="">Sin DT asignado</option>
                            @foreach($dts as $dt)
                                <option value="{{ $dt->id }}" {{ (old('dt_user_id', $equipo->dt_user_id) == $dt->id) ? 'selected' : '' }}>
                                    {{ $dt->name }} ({{ $dt->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('dt_user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('admin.equipos.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

