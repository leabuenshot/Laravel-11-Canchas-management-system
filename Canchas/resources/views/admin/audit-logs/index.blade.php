@extends('layouts.admin')

@section('title', 'Audit Log')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-journal-text"></i> Audit Log</h2>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Usuario</th>
                        <th>Acción</th>
                        <th>Entidad</th>
                        <th>ID Entidad</th>
                        <th>Payload</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($auditLogs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                            <td>{{ $log->user ? $log->user->name : 'Sistema' }}</td>
                            <td><span class="badge bg-info">{{ $log->accion }}</span></td>
                            <td>{{ $log->entidad }}</td>
                            <td>{{ $log->entidad_id }}</td>
                            <td>
                                @if($log->payload)
                                    <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#payload-{{ $log->id }}" aria-expanded="false">
                                        Ver
                                    </button>
                                    <div class="collapse mt-2" id="payload-{{ $log->id }}">
                                        <pre class="bg-light p-2 rounded small">{{ json_encode($log->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No hay registros de auditoría.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $auditLogs->links() }}
        </div>
    </div>
</div>
@endsection

