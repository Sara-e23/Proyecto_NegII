@extends('logistica.layouts.app')

@section('title', 'Procesos ERP Logística')

@push('head')
<style>
    .erp-dark-wrap {
        background: radial-gradient(circle at top left, #182a8f 0%, #0b0f4f 45%, #060826 100%);
        border-radius: 24px;
        padding: 24px;
        color: #fff;
        overflow: hidden;
    }

    .process-card {
        background: linear-gradient(135deg, rgba(43, 92, 255, .35), rgba(24, 40, 130, .45));
        border: 1px solid rgba(255, 255, 255, .10);
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, .15);
        color: #fff;
        padding: 18px;
        height: 100%;
    }

    .mini-kpi {
        border-radius: 16px;
        padding: 18px;
        background: rgba(255, 255, 255, .06);
        border: 1px solid rgba(255, 255, 255, .08);
    }

    .mini-kpi .num {
        font-size: 1.5rem;
        font-weight: 800;
    }

    .progress-dark {
        height: 10px;
        background: rgba(255, 255, 255, .10);
        border-radius: 999px;
        overflow: hidden;
    }

    .progress-dark .bar {
        height: 100%;
        border-radius: 999px;
    }

    .status-pill {
        border-radius: 999px;
        padding: 6px 12px;
        font-size: .75rem;
        font-weight: 700;
        display: inline-block;
    }
</style>
@endpush

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-0">
            <i class="bi bi-diagram-3 me-2 text-primary"></i>Procesos ERP
        </h4>
        <p class="text-muted small mb-0">Automatización y seguimiento de operaciones logísticas internas</p>
    </div>

    <a href="{{ route('logistica.dashboard') }}" class="btn btn-outline-secondary rounded-pill">
        <i class="bi bi-arrow-left me-1"></i>Volver
    </a>
</div>

<div class="erp-dark-wrap">
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="mini-kpi">
                <div class="text-white-50 small">Total procesos</div>
                <div class="num">{{ $stats['total'] }}</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="mini-kpi">
                <div class="text-white-50 small">Activos</div>
                <div class="num text-info">{{ $stats['activos'] }}</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="mini-kpi">
                <div class="text-white-50 small">Pendientes</div>
                <div class="num text-warning">{{ $stats['pendientes'] }}</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="mini-kpi">
                <div class="text-white-50 small">Completados</div>
                <div class="num text-success">{{ $stats['completados'] }}</div>
            </div>
        </div>
    </div>

    <div class="mb-3">
        <h5 class="fw-bold mb-1">Procesos Internos de Logística</h5>
        <div class="text-white-50 small">Flujo operativo de inventario, traslados, recursos, mantenimiento y atención entre sucursales</div>
    </div>

    <div class="row g-3">
        @forelse($procesos as $proceso)
        <div class="col-md-6 col-xl-4">
            <div class="process-card">
                <div class="d-flex align-items-start justify-content-between mb-2">
                    @php
                    $estado = strtolower($proceso->estado);
                    $badge = match($estado) {
                    'activo' => 'background:rgba(13,202,240,.18); color:#8fe8ff;',
                    'pendiente' => 'background:rgba(255,193,7,.18); color:#ffe08a;',
                    'completado' => 'background:rgba(25,135,84,.18); color:#72f2ae;',
                    'pausado' => 'background:rgba(108,117,125,.20); color:#e0e0e0;',
                    default => 'background:rgba(108,117,125,.20); color:#e0e0e0;',
                    };
                    @endphp

                    <span class="status-pill" style="{{ $badge }}">
                        {{ ucfirst($proceso->estado) }}
                    </span>

                    <div class="small text-white-50">{{ $proceso->codigo }}</div>
                </div>

                <h6 class="fw-bold mb-1">{{ $proceso->nombre }}</h6>

                <div class="text-white-50 small mb-3">
                    {{ $proceso->descripcion ?: 'Sin descripción.' }}
                </div>

                <div class="small mb-1">Progreso</div>

                <div class="progress-dark mb-2">
                    @php
                    $barColor = match($estado) {
                    'activo' => 'linear-gradient(90deg, #00c6ff, #0072ff)',
                    'pendiente' => 'linear-gradient(90deg, #ffd54f, #ffb300)',
                    'completado' => 'linear-gradient(90deg, #00f5a0, #00d9f5)',
                    'pausado' => 'linear-gradient(90deg, #adb5bd, #6c757d)',
                    default => 'linear-gradient(90deg, #adb5bd, #6c757d)',
                    };
                    @endphp

                    <div class="bar" style="width: {{ $proceso->progreso }}%; background: {{ $barColor }};"></div>
                </div>

                <div class="d-flex justify-content-between small mb-3">
                    <span>{{ $proceso->progreso }}%</span>
                    <span>{{ $proceso->area ?? 'Logística' }}</span>
                </div>

                <div class="small text-white-50">
                    Inicio: {{ $proceso->fecha_inicio ? \Carbon\Carbon::parse($proceso->fecha_inicio)->format('Y-m-d') : '—' }}
                    @if($proceso->sucursal)
                    · {{ $proceso->sucursal }}
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center text-white-50 py-5">
                No hay procesos registrados todavía.
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection