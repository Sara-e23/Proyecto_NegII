

<?php $__env->startSection('title', 'Recursos'); ?>

<?php $__env->startSection('content'); ?>
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-dark text-white d-flex flex-wrap justify-content-between align-items-center py-3 rounded-top-4">
        <h3 class="mb-0">Inventario de Bienes de la Empresa</h3>

        <div class="d-flex gap-2">
            <a href="<?php echo e(route('logistica.dashboard')); ?>" class="btn btn-outline-light rounded-pill px-3">
                &larr; Volver al Panel
            </a>
            <a href="<?php echo e(route('logistica.recursos.create')); ?>" class="btn btn-primary rounded-pill px-4">
                + Registrar Nuevo Bien
            </a>
        </div>
    </div>

    <div class="card-body">
        <?php if(session('success')): ?>
        <div class="alert alert-success rounded-4">
            <?php echo e(session('success')); ?>

        </div>
        <?php endif; ?>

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
                    <?php $__empty_1 = true; $__currentLoopData = $recursos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $recurso): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($recurso->id_recurso); ?></td>
                        <td><strong><?php echo e($recurso->nombre_bien); ?></strong></td>
                        <td><span class="badge bg-secondary"><?php echo e($recurso->categoria); ?></span></td>

                        <form action="<?php echo e(route('logistica.recursos.update', $recurso->id_recurso)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>

                            <td>
                                <select name="sucursal" class="form-select form-select-sm" required>
                                    <option value="Sucursal A" <?php echo e($recurso->sucursal == 'Sucursal A' ? 'selected' : ''); ?>>Sucursal A</option>
                                    <option value="Sucursal B" <?php echo e($recurso->sucursal == 'Sucursal B' ? 'selected' : ''); ?>>Sucursal B</option>
                                </select>
                            </td>

                            <td>
                                <select name="estado_actual" class="form-select form-select-sm" required>
                                    <option value="Disponible" <?php echo e($recurso->estado_actual == 'Disponible' ? 'selected' : ''); ?>>Disponible</option>
                                    <option value="En uso" <?php echo e($recurso->estado_actual == 'En uso' ? 'selected' : ''); ?>>En uso</option>
                                    <option value="En mantenimiento" <?php echo e($recurso->estado_actual == 'En mantenimiento' ? 'selected' : ''); ?>>En mantenimiento</option>
                                    <option value="Dañado" <?php echo e($recurso->estado_actual == 'Dañado' ? 'selected' : ''); ?>>Dañado</option>
                                </select>
                            </td>

                            <td class="text-muted small">
                                <?php echo e($recurso->usuario ? $recurso->usuario->name : 'Sin registro'); ?>

                            </td>

                            <td>
                                <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">
                                    Actualizar
                                </button>
                            </td>
                        </form>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            No hay bienes registrados en el sistema todavía.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('logistica.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dell\OneDrive\Desktop\8vo Semestre\Neg2\Proyecto_NegII\Proyecto_NegII\resources\views/logistica/recursos/index.blade.php ENDPATH**/ ?>