@extends('layouts.public')

@section('title', 'Tabla de Posiciones - ' . $categoria->nombre)

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Tabla de Posiciones</h1>
            <h2 class="h4 text-muted mb-3">{{ $categoria->nombre }}</h2>
            <p class="text-muted">Torneo: {{ $categoria->torneo->nombre }} ({{ $categoria->torneo->temporada }})</p>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center" style="width: 60px;">Pos</th>
                                    <th>Equipo</th>
                                    <th class="text-center">PJ</th>
                                    <th class="text-center">PG</th>
                                    <th class="text-center">PE</th>
                                    <th class="text-center">PP</th>
                                    <th class="text-center">GF</th>
                                    <th class="text-center">GC</th>
                                    <th class="text-center">DG</th>
                                    <th class="text-center"><strong>PTS</strong></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tabla as $fila)
                                    <tr>
                                        <td class="text-center fw-bold">{{ $fila['posicion'] }}</td>
                                        <td>
                                            @if($fila['equipo']->color1)
                                                <span class="badge" style="background-color: {{ $fila['equipo']->color1 }}; color: {{ $fila['equipo']->color2 ?? '#fff' }}; padding: 0.25rem 0.5rem;">
                                                    {{ $fila['equipo']->nombre }}
                                                </span>
                                            @else
                                                {{ $fila['equipo']->nombre }}
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $fila['PJ'] }}</td>
                                        <td class="text-center text-success fw-bold">{{ $fila['PG'] }}</td>
                                        <td class="text-center text-warning fw-bold">{{ $fila['PE'] }}</td>
                                        <td class="text-center text-danger fw-bold">{{ $fila['PP'] }}</td>
                                        <td class="text-center">{{ $fila['GF'] }}</td>
                                        <td class="text-center">{{ $fila['GC'] }}</td>
                                        <td class="text-center {{ $fila['DG'] > 0 ? 'text-success' : ($fila['DG'] < 0 ? 'text-danger' : '') }}">
                                            {{ $fila['DG'] > 0 ? '+' : '' }}{{ $fila['DG'] }}
                                        </td>
                                        <td class="text-center bg-primary text-white fw-bold fs-5">{{ $fila['PTS'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center">No hay partidos finalizados para calcular la tabla de posiciones.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(count($tabla) > 0)
        <div class="row mt-4">
            <div class="col-12">
                <div class="card bg-light">
                    <div class="card-body">
                        <h5 class="card-title">Leyenda</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>PJ:</strong> Partidos Jugados</p>
                                <p class="mb-1"><strong>PG:</strong> Partidos Ganados</p>
                                <p class="mb-1"><strong>PE:</strong> Partidos Empatados</p>
                                <p class="mb-1"><strong>PP:</strong> Partidos Perdidos</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>GF:</strong> Goles a Favor</p>
                                <p class="mb-1"><strong>GC:</strong> Goles en Contra</p>
                                <p class="mb-1"><strong>DG:</strong> Diferencia de Goles</p>
                                <p class="mb-1"><strong>PTS:</strong> Puntos (Victoria: 3, Empate: 1, Derrota: 0)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

