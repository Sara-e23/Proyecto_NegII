

<?php $__env->startSection('title','Detalle de usuario'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1 text-uppercase" style="font-weight:900;">Usuario</h1>
        <div class="text-muted"><?php echo e($user->name); ?> • <?php echo e($user->email); ?></div>
    </div>

    <a href="<?php echo e(route('admin.usuarios.index')); ?>" class="btn btn-outline-dark rounded-pill">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-xl-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-uppercase mb-2" style="font-weight:900;">Resumen</div>

                <div class="row g-2 small">
                    <div class="col-6 text-muted">Rol</div>
                    <div class="col-6 text-end fw-semibold">
                        <?php echo e($user->roles->pluck('name')->implode(', ') ?: '—'); ?>

                    </div>

                    <div class="col-6 text-muted">Pedidos</div>
                    <div class="col-6 text-end fw-semibold"><?php echo e((int) ($kpis->total_pedidos ?? 0)); ?></div>

                    <div class="col-6 text-muted">Gastado</div>
                    <div class="col-6 text-end fw-semibold">$ <?php echo e(number_format($kpis->total_gastado ?? 0, 2)); ?></div>

                    <div class="col-6 text-muted">Última compra</div>
                    <div class="col-6 text-end text-muted">
                        <?php echo e($kpis->ultima_compra ? \Carbon\Carbon::parse($kpis->ultima_compra)->diffForHumans() : 'Sin compras'); ?>

                    </div>

                    <div class="col-6 text-muted">Pago más usado</div>
                    <div class="col-6 text-end fw-semibold"><?php echo e($metodoPago->metodo_pago ?? '—'); ?></div>

                    <?php if(isset($user->last_login)): ?>
                    <div class="col-6 text-muted">Último login</div>
                    <div class="col-6 text-end text-muted">
                        <?php echo e($user->last_login ? \Carbon\Carbon::parse($user->last_login)->diffForHumans() : '—'); ?>

                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="text-uppercase" style="font-weight:900;">Gasto por mes</div>
                    <span class="badge rounded-pill text-bg-dark">MXN</span>
                </div>
                <div style="height:280px;">
                    <canvas id="gastoMesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-xl-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-uppercase mb-2" style="font-weight:900;">Top compras</div>
                <div class="text-muted small mb-2">Productos más comprados por este usuario.</div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Producto</th>
                                <th class="text-end">Cantidad</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $topCompras; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="fw-semibold"><?php echo e($t->nombre_producto); ?></td>
                                <td class="text-end"><?php echo e((int) $t->total); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="2" class="text-muted">Sin datos todavía.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <div class="col-12 col-xl-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-uppercase mb-2" style="font-weight:900;">Últimos pedidos</div>
                <div class="text-muted small mb-2">Historial reciente (máx 10).</div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Estado</th>
                                <th class="text-end">Total</th>
                                <th class="text-end">Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $ultimosPedidos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="fw-semibold">#<?php echo e($p->id); ?></td>
                                <td>
                                    <span class="badge rounded-pill
                    <?php if($p->estado==='entregado' || $p->estado==='completado'): ?> text-bg-success
                    <?php elseif($p->estado==='cancelado'): ?> text-bg-danger
                    <?php else: ?> text-bg-warning <?php endif; ?>">
                                        <?php echo e(ucfirst($p->estado)); ?>

                                    </span>
                                </td>
                                <td class="text-end fw-semibold">$ <?php echo e(number_format($p->total,2)); ?></td>
                                <td class="text-end text-muted"><?php echo e($p->created_at?->diffForHumans()); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="text-muted">Sin pedidos aún.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <div class="text-uppercase mb-1" style="font-weight:900;">Tickets de Atención</div>
                        <div class="text-muted small mb-2">Historial de incidencias reportadas (CRM).</div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Asunto</th>
                                <th>Prioridad</th>
                                <th>Estado</th>
                                <th>Fecha</th>
                                <th class="text-end">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $user->tickets()->latest()->take(5)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="fw-semibold">#<?php echo e($ticket->id); ?></td>
                                <td><?php echo e(\Illuminate\Support\Str::limit($ticket->asunto, 50)); ?></td>
                                <td>
                                    <?php if($ticket->prioridad == 'Urgente'): ?>
                                        <span class="badge bg-danger">Urgente</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Normal</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($ticket->estado == 'Abierto'): ?>
                                        <span class="badge bg-warning text-dark">Abierto</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Cerrado</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted"><?php echo e(\Carbon\Carbon::parse($ticket->created_at)->format('d/m/Y')); ?></td>
                                <td class="text-end">
                                    <a href="<?php echo e(route('admin.atencion.ticket.show', $ticket->id)); ?>" class="btn btn-sm btn-outline-dark rounded-pill">Gestionar</a>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-muted text-center py-3">Este usuario no ha registrado tickets.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const ctx = document.getElementById('gastoMesChart');

    const labels = <?php echo json_encode($ventasPorMes - > keys() - > values(), 15, 512) ?>;
    const data = <?php echo json_encode($ventasPorMes - > values() - > values(), 15, 512) ?>;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Gasto',
                data: data,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\sethv\gaterillas-main2\resources\views/administrador/usuarios/show.blade.php ENDPATH**/ ?>