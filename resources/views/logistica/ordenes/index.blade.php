@extends('cliente.layouts.cliente') @section('content')
<div class="container mx-auto mt-5">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
            <h3 class="mb-0">Órdenes Empresariales a Despachar</h3>
            <a href="{{ route('logistica.dashboard') }}" class="btn btn-outline-light rounded-pill px-3">
                &larr; Volver al Panel
            </a>
        </div>
        
        <div class="card-body">
            <p class="text-muted mb-4">Módulo de visualización de logística. Las modificaciones de pago o estado competen a ventas/administración.</p>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th># Orden</th>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th>Monto Total</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ordenes as $orden)
                            <tr>
                                <td><strong>{{ $orden->id }}</strong></td>
                                <td>{{ \Carbon\Carbon::parse($orden->created_at)->format('d/m/Y') }}</td>
                                <!-- <td>{{ $orden->cliente->name ?? 'Cliente General' }}</td> -->
                                 <td>Cliente #{{ $orden->cliente_id }}</td>
                                <td>${{ number_format($orden->total, 2) }}</td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ $orden->estado ?? 'Pendiente' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('logistica.ordenes.show', $orden->id) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                        Ver Detalles
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No hay órdenes empresariales para mostrar en este momento.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection