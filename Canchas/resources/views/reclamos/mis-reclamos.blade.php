@extends(auth()->check() && auth()->user()->isDT() ? 'layouts.app' : 'layouts.public')

@section('title', 'Mis Reclamos')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Mis Reclamos</h1>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Fecha Partido</th>
                    <th>Partido</th>
                    <th>Tipo</th>
                    <th>Estado</th>
                    <th>Fecha Reclamo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reclamos as $reclamo)
                    <tr>
                        <td>{{ $reclamo->partido->fecha->format('d/m/Y') }}</td>
                        <td>
                            {{ $reclamo->partido->local->nombre }} vs {{ $reclamo->partido->visitante->nombre }}
                        </td>
                        <td>{{ $reclamo->tipo }}</td>
                        <td>
                            @php
                                $badgeClass = match($reclamo->estado) {
                                    'ingresado' => 'bg-secondary',
                                    'en_revision' => 'bg-primary',
                                    'solicitar_descargo' => 'bg-warning',
                                    'resuelto' => 'bg-success',
                                    'cerrado' => 'bg-dark',
                                    'apelacion' => 'bg-info',
                                    default => 'bg-secondary'
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ ucfirst(str_replace('_', ' ', $reclamo->estado)) }}</span>
                        </td>
                        <td>{{ $reclamo->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('reclamos.show', $reclamo) }}" class="btn btn-sm btn-outline-primary">
                                Ver
                            </a>
                            @if($reclamo->estado === 'solicitar_descargo')
                                @php
                                    $user = auth()->user();
                                    $equipo = $user->equipos()->first();
                                    $partido = $reclamo->partido;
                                    $esRival = $equipo && ($partido->local_id === $equipo->id || $partido->visitante_id === $equipo->id) && $reclamo->creado_por_user_id !== $user->id;
                                @endphp
                                @if($esRival && !$reclamo->descargos->where('user_id', $user->id)->count())
                                    <a href="{{ route('reclamos.crear-descargo', $reclamo) }}" class="btn btn-sm btn-outline-warning">
                                        Cargar Descargo
                                    </a>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No has creado ningún reclamo.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center">
        {{ $reclamos->links() }}
    </div>
</div>
@endsection


