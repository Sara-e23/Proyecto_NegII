@extends('logistica.layouts.app')

@section('title', 'Recursos')

@section('content')
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-dark text-white d-flex flex-wrap justify-content-between align-items-center py-3 rounded-top-4">
        <h3 class="mb-0">Inventario de Bienes de la Empresa</h3>

        <div class="d-flex gap-2">
            <a href="{{ route('logistica.dashboard') }}" class="btn btn-outline-light rounded-pill px-3">
                &larr; Volver al Panel
            </a>
            <a href="{{ route('logistica.recursos.create') }}" class="btn btn-primary rounded-pill px-4">
                + Registrar Nuevo Bien
            </a>
        </div>
    </div>

    <div class="card-body">
        @if(session('success'))
        <div class="alert alert-success rounded-4">
            {{ session('success') }}
        </div>
        @endif

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre del Bien</th>
                        <th>Categoría</th>
                        <th>Sucursal Actual</th>
                        <th>Estado Actual</th>
                        <th>Último en modificar</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recursos as $recurso)
                    <tr>
                        <td>{{ $recurso->id_recurso }}</td>
                        <td><strong>{{ $recurso->nombre_bien }}</strong></td>
                        <td><span class="badge bg-secondary">{{ $recurso->categoria }}</span></td>

                        <form action="{{ route('logistica.recursos.update', $recurso->id_recurso) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <td>
                                <select name="sucursal" class="form-select form-select-sm" required>
                                    <option value="Sucursal A" {{ $recurso->sucursal == 'Sucursal A' ? 'selected' : '' }}>Sucursal A</option>
                                    <option value="Sucursal B" {{ $recurso->sucursal == 'Sucursal B' ? 'selected' : '' }}>Sucursal B</option>
                                </select>
                            </td>

                            <td>
                                <select name="estado_actual" class="form-select form-select-sm" required>
                                    <option value="Disponible" {{ $recurso->estado_actual == 'Disponible' ? 'selected' : '' }}>Disponible</option>
                                    <option value="En uso" {{ $recurso->estado_actual == 'En uso' ? 'selected' : '' }}>En uso</option>
                                    <option value="En mantenimiento" {{ $recurso->estado_actual == 'En mantenimiento' ? 'selected' : '' }}>En mantenimiento</option>
                                    <option value="Dañado" {{ $recurso->estado_actual == 'Dañado' ? 'selected' : '' }}>Dañado</option>
                                </select>
                            </td>

                            <td class="text-muted small">
                                {{ $recurso->usuario ? $recurso->usuario->name : 'Sin registro' }}
                            </td>

                            <td>
                                <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">
                                    Actualizar
                                </button>
                            </td>
                        </form>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            No hay bienes registrados en el sistema todavía.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection