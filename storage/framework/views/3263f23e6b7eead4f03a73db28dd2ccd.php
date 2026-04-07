

<?php $__env->startSection('title', 'Órdenes Empresariales'); ?>

<?php $__env->startSection('content'); ?>
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-dark text-white d-flex flex-wrap justify-content-between align-items-center py-3 rounded-top-4">
        <h3 class="mb-0">Órdenes Empresariales a Despachar</h3>

        <div class="d-flex gap-2">
            <a href="<?php echo e(route('logistica.dashboard')); ?>" class="btn btn-outline-light rounded-pill px-3">
                &larr; Volver al Panel
            </a>
            <a href="<?php echo e(route('logistica.ordenes.create')); ?>" class="btn btn-primary rounded-pill px-4">
                + Nueva Orden
            </a>
        </div>
    </div>

    <div class="card-body">
        <p class="text-muted mb-4">
            Módulo de visualización de logística. Aquí puedes consultar órdenes empresariales y gestionar despachos.
        </p>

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
                    <?php $__empty_1 = true; $__currentLoopData = $ordenes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $orden): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><strong><?php echo e($orden->id); ?></strong></td>
                        <td><?php echo e(\Carbon\Carbon::parse($orden->created_at)->format('d/m/Y')); ?></td>
                        <td>Cliente #<?php echo e($orden->cliente_id); ?></td>
                        <td>$<?php echo e(number_format($orden->total, 2)); ?></td>
                        <td>
                            <span class="badge bg-info text-dark">
                                <?php echo e($orden->estado ?? 'Pendiente'); ?>

                            </span>
                        </td>
                        <td>
                            <a href="<?php echo e(route('logistica.ordenes.show', $orden->id)); ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                Ver Detalles
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            No hay órdenes empresariales para mostrar en este momento.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('logistica.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dell\OneDrive\Desktop\8vo Semestre\Neg2\Proyecto_NegII\Proyecto_NegII\resources\views/logistica/ordenes/index.blade.php ENDPATH**/ ?>