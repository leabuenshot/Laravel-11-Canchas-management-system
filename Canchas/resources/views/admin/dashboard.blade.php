@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Bienvenido al Panel de Administración</h5>
                <p class="card-text">
                    Has iniciado sesión como: <strong>{{ auth()->user()->name }}</strong><br>
                    Rol: <strong>{{ auth()->user()->role }}</strong><br>
                    Email: <strong>{{ auth()->user()->email }}</strong>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

