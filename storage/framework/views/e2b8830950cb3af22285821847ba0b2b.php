

<?php $__env->startSection('title', 'Dashboard de Ventas'); ?>

<?php $__env->startPush('head'); ?>
<style>
    .kpi-card { border: none; border-radius: 16px; transition: transform .15s; }
    .kpi-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,.08); }
    .kpi-icon { width: 52px; height: 52px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
    .section-title { font-size: .7rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; color: #9ca3af; margin-bottom: .75rem; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-graph-up me-2 text-primary"></i>Dashboard de Ventas</h4>
        <p class="text-muted small mb-0">Resumen de rendimiento y métricas operativas</p>
    </div>
</div>


<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card kpi-card shadow-sm p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="kpi-icon bg-success bg-opacity-10 text-success"><i class="bi bi-cash-stack"></i></div>
                <div>
                    <div class="text-muted small">Mis Ventas</div>
                    <div class="fw-bold fs-5">$<?php echo e(number_format($ventasTotales, 2)); ?></div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-md-3">
        <div class="card kpi-card shadow-sm p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="kpi-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-briefcase-fill"></i></div>
                <div>
                    <div class="text-muted small">Órdenes cerradas</div>
                    <div class="fw-bold fs-5"><?php echo e($ordenesProcesadas); ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card kpi-card shadow-sm p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="kpi-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-clock-fill"></i></div>
                <div>
                    <div class="text-muted small">Órdenes pendientes</div>
                    <div class="fw-bold fs-5"><?php echo e($ordenesPendientes); ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card kpi-card shadow-sm p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="kpi-icon bg-info bg-opacity-10 text-info"><i class="bi bi-people-fill"></i></div>
                <div>
                    <div class="text-muted small">Total Órdenes</div>
                    <div class="fw-bold fs-5"><?php echo e($totalOrdenes); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card shadow-sm rounded-4 p-3 h-100">
            <div class="section-title">Mis Ventas · últimos 7 días</div>
            <canvas id="chartVentas" height="120"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm rounded-4 p-3 h-100">
            <div class="section-title">Mis Órdenes por día</div>
            <canvas id="chartOrdenes" height="120"></canvas>
        </div>
    </div>
</div>


<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card shadow-sm rounded-4 p-4 h-100">
            <div class="section-title">Mis mejores clientes</div>
            <?php $__empty_1 = true; $__currentLoopData = $topClientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center"
                             style="width:34px;height:34px;font-weight:700;font-size:.85rem;">
                            <?php echo e(strtoupper(substr($tc->cliente->name ?? '?', 0, 2))); ?>

                        </div>
                        <div>
                            <div class="fw-semibold small"><?php echo e($tc->cliente->name ?? '—'); ?></div>
                            <div class="text-muted" style="font-size:.72rem;"><?php echo e($tc->total_ordenes); ?> órdenes</div>
                        </div>
                    </div>
                    <span class="fw-bold text-success small">$<?php echo e(number_format($tc->total_ventas, 2)); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-muted small text-center mt-3">Sin órdenes completadas aún.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm rounded-4 p-4 h-100">
            <div class="section-title">Mis últimas órdenes</div>
            <?php $__empty_1 = true; $__currentLoopData = $ultimasOrdenes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div>
                        
                        <a href="#" class="fw-semibold small text-decoration-none text-dark">
                            #<?php echo e($o->id); ?> – <?php echo e($o->cliente->name ?? '—'); ?>

                        </a>
                        <div class="text-muted" style="font-size:.72rem;"><?php echo e($o->created_at->diffForHumans()); ?></div>
                    </div>
                    <span class="badge rounded-pill" style="
                        <?php switch($o->estado):
                            case ('pendiente'): ?>  background:#fff3cd;color:#856404; <?php break; ?>
                            <?php case ('procesando'): ?> background:#cff4fc;color:#055160; <?php break; ?>
                            <?php case ('completado'): ?> background:#d1e7dd;color:#0f5132; <?php break; ?>
                            <?php case ('cancelado'): ?>  background:#f8d7da;color:#842029; <?php break; ?>
                            <?php default: ?>            background:#e2e3e5;color:#41464b;
                        <?php endswitch; ?>
                    "><?php echo e(ucfirst($o->estado)); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-muted small text-center mt-3">Sin órdenes registradas.</p>
            <?php endif; ?>
        </div>
    </div>
</div>


<div class="card shadow-sm rounded-4 p-4">
    <div class="section-title">Accesos rápidos</div>
    <div class="row g-2">
        <div class="col-6 col-md-3">
            
            <a href="<?php echo e(route('vendedor.ordenes.create')); ?>" class="btn btn-primary rounded-4 w-100">
                <i class="bi bi-plus-circle me-1"></i> Nueva orden
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="<?php echo e(route('vendedor.ordenes.index')); ?>" class="btn btn-outline-primary rounded-4 w-100">
                <i class="bi bi-briefcase me-1"></i> Todas las órdenes
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="<?php echo e(route('vendedor.clientes.index')); ?>" class="btn btn-outline-dark rounded-4 w-100">
                <i class="bi bi-people me-1"></i> Mis Clientes
            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<script>
(function() {
    var erpLabels  = <?php echo json_encode($labelsChart, 15, 512) ?>;
    var erpVentas  = <?php echo json_encode($ventasChart, 15, 512) ?>;
    var erpOrdenes = <?php echo json_encode($ordenesChart, 15, 512) ?>;

    function initErpCharts() {
        var canvasVentas  = document.getElementById('chartVentas');
        var canvasOrdenes = document.getElementById('chartOrdenes');

        if (!canvasVentas || !canvasOrdenes) return;

        new Chart(canvasVentas.getContext('2d'), {
            type: 'line',
            data: {
                labels: erpLabels,
                datasets: [{
                    label: 'Ventas ($)',
                    data: erpVentas,
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13,110,253,.08)',
                    borderWidth: 2.5,
                    tension: .4,
                    fill: true,
                    pointBackgroundColor: '#0d6efd',
                    pointRadius: 4,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f0f0f0' } },
                    x: { grid: { display: false } }
                }
            }
        });

        new Chart(canvasOrdenes.getContext('2d'), {
            type: 'bar',
            data: {
                labels: erpLabels,
                datasets: [{
                    label: 'Órdenes',
                    data: erpOrdenes,
                    backgroundColor: 'rgba(25,135,84,.75)',
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f0f0f0' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initErpCharts);
    } else {
        initErpCharts();
    }
})();
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('vendedor.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dell\OneDrive\Desktop\8vo Semestre\Neg2\Proyecto_NegII\Proyecto_NegII\resources\views/vendedor/partials/dashboard_erp.blade.php ENDPATH**/ ?>