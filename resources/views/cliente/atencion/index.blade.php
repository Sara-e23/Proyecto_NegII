@extends('cliente.layouts.cliente')

@section('title','Mis Tickets de Atención')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4" style="font-weight:900;">Mis Tickets de Atención</h1>
        <a href="{{ route('cliente.atencion.ticket.create') }}" class="btn btn-dark">Nuevo Ticket</a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($tickets->isEmpty())
    <div class="alert alert-secondary">No tienes tickets de atención registrados.</div>
    @else
    <div class="list-group">
        @foreach($tickets as $ticket)
        <div class="list-group-item d-flex justify-content-between align-items-start">
            <div>
                <div class="fw-semibold">{{ $ticket->asunto }}</div>
                <div class="text-muted small">
                    Fecha: {{ \Carbon\Carbon::parse($ticket->created_at)->format('d/m/Y H:i') }} | 
                    Estado: 
                    @if($ticket->estado == 'Abierto')
                        <span class="badge bg-warning text-dark">Abierto</span>
                    @else
                        <span class="badge bg-success">Cerrado</span>
                    @endif
                    | Prioridad:
                    @if($ticket->prioridad == 'Urgente')
                        <span class="badge bg-danger text-light">Urgente</span>
                    @else
                        <span class="badge bg-secondary">Normal</span>
                    @endif
                </div>
            </div>
            <div class="text-end">
                <a href="{{ route('cliente.atencion.ticket.show', $ticket->id) }}" class="btn btn-outline-dark btn-sm mt-2">Ver Detalle</a>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
