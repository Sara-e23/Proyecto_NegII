@extends('cliente.layouts.cliente')

@section('title','Detalle de Ticket')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4" style="font-weight:900;">Detalle de Ticket</h1>
        <a href="{{ route('cliente.atencion.tickets') }}" class="btn btn-outline-secondary">Regresar</a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0 fw-bold">{{ $ticket->asunto }}</h5>
            <small class="text-muted">Enviado el {{ \Carbon\Carbon::parse($ticket->created_at)->format('d/m/Y H:i') }}</small>
        </div>
        <div class="card-body">
            <p>{{ $ticket->mensaje }}</p>
            <hr>
            <div class="d-flex justify-content-end gap-2">
                @if($ticket->prioridad == 'Urgente')
                    <span class="badge bg-danger p-2">Prioridad: Urgente</span>
                @else
                    <span class="badge bg-secondary p-2">Prioridad: Normal</span>
                @endif

                @if($ticket->estado == 'Abierto')
                    <span class="badge bg-warning text-dark p-2">Estado: Abierto</span>
                @else
                    <span class="badge bg-success p-2">Estado: Cerrado</span>
                @endif
            </div>
        </div>
    </div>

    @if($ticket->respuesta)
    <h5 class="fw-bold mb-3">Respuesta del Equipo:</h5>
    <div class="card border-0 bg-light">
        <div class="card-body">
            <p class="mb-0">{{ $ticket->respuesta }}</p>
        </div>
    </div>
    @elseif($ticket->estado == 'Cerrado' && !$ticket->respuesta)
    <div class="alert alert-info">El ticket ha sido cerrado sin una respuesta textual.</div>
    @else
    <div class="alert alert-warning">Aún no hay respuesta para este ticket. Te notificaremos pronto.</div>
    @endif
</div>
@endsection
