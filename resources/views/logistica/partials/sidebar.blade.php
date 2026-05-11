@php
$isActive = fn($patterns) => collect((array) $patterns)->contains(fn($pattern) => request()->routeIs($pattern));
@endphp

<div class="d-flex align-items-center gap-3 mb-4">
    <div>
        <div class="text-uppercase fw-bold" style="font-size: 2rem; line-height:1;">Logística</div>
        <div class="text-muted">Panel interno</div>
    </div>
</div>

<div class="sidebar-section-title">ERP</div>

<a href="{{ route('logistica.dashboard') }}"
    class="sidebar-link {{ $isActive(['logistica.dashboard']) ? 'active' : '' }}">
    <span class="sidebar-text">
        <i class="bi bi-cpu sidebar-icon"></i>
        Dashboard ERP
    </span>
    <i class="bi bi-chevron-right sidebar-chevron"></i>
</a>

<a href="{{ route('logistica.ordenes.index') }}"
    class="sidebar-link {{ $isActive(['logistica.ordenes.*']) ? 'active' : '' }}">
    <span class="sidebar-text">
        <i class="bi bi-briefcase sidebar-icon"></i>
        Órdenes Empresariales
    </span>
    <i class="bi bi-chevron-right sidebar-chevron"></i>
</a>

<a href="{{ route('logistica.recursos.index') }}"
    class="sidebar-link {{ $isActive(['logistica.recursos.*']) ? 'active' : '' }}">
    <span class="sidebar-text">
        <i class="bi bi-boxes sidebar-icon"></i>
        Recursos
    </span>
    <i class="bi bi-chevron-right sidebar-chevron"></i>
</a>

<a href="{{ route('logistica.procesos') }}"
    class="sidebar-link {{ $isActive(['logistica.procesos']) ? 'active' : '' }}">
    <span class="sidebar-text">
        <i class="bi bi-diagram-3 sidebar-icon"></i>
        Procesos
    </span>
    <i class="bi bi-chevron-right sidebar-chevron"></i>
</a>

<div class="sidebar-section-title">Mi cuenta</div>

<a href="{{ route('logistica.cuenta') }}"
    class="sidebar-link {{ $isActive(['logistica.cuenta']) ? 'active' : '' }}">
    <span class="sidebar-text">
        <i class="bi bi-gear sidebar-icon"></i>
        Ajustes / Datos
    </span>
    <i class="bi bi-chevron-right sidebar-chevron"></i>
</a>

<form method="POST" action="{{ route('logout') }}" class="mt-4">
    @csrf
    <button type="submit" class="logout-btn">
        <i class="bi bi-box-arrow-right me-1"></i> Cerrar sesión
    </button>
</form>