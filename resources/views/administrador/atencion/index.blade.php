@extends('layouts.panel')

@section('title','Tickets de Atención al Cliente')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-uppercase fw-black">Atención al Cliente (CRM)</h1>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle text-nowrap">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Asunto</th>
                        <th>Prioridad</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                    <tr>
                        <td>#{{ $ticket->id }}</td>
                        <td>
                            @if($ticket->cliente)
                                <a href="{{ route('admin.usuarios.show', $ticket->cliente->id) }}" class="text-decoration-none fw-semibold">
                                    {{ $ticket->cliente->name }}
                                </a>
                            @else
                                <span class="text-muted">Cliente Eliminado</span>
                            @endif
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($ticket->asunto, 40) }}</td>
                        <td>
                            @if($ticket->prioridad == 'Urgente')
                                <span class="badge bg-danger text-light">Urgente</span>
                            @else
                                <span class="badge border border-secondary text-secondary">Normal</span>
                            @endif
                        </td>
                        <td>
                            @if($ticket->estado == 'Abierto')
                                <span class="badge bg-warning text-dark">Abierto</span>
                            @else
                                <span class="badge bg-success">Cerrado</span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($ticket->created_at)->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.atencion.ticket.show', $ticket->id) }}" class="btn btn-sm btn-outline-dark rounded-pill shadow-sm">
                                Gestor <i class="bi bi-arrow-right"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            No hay tickets registrados.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $tickets->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
