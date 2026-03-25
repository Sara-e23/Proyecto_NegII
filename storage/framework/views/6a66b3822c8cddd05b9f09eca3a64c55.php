 <?php $__env->startSection('content'); ?>
<div class="container mx-auto mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
            <h3 class="mb-0">Inventario de Bienes de la Empresa (Logística)</h3>
            <a href="<?php echo e(route('logistica.dashboard')); ?>" class="btn btn-outline-light rounded-pill px-3 me-2">
                    &larr; Volver al Panel
            </a>
            <a href="<?php echo e(route('logistica.recursos.create')); ?>" class="btn btn-primary rounded-pill px-4">
                + Registrar Nuevo Bien
            </a>
        </div>
        
        <div class="card-body">
            <?php if(session('success')): ?>
                <div class="alert alert-success">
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
                        <?php $__currentLoopData = $recursos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $recurso): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            Actualizar
                                        </button>
                                    </td>
                                </form>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            
            <?php if($recursos->isEmpty()): ?>
                <div class="alert alert-warning text-center mt-3">
                    No hay bienes registrados en el sistema todavía.
                </div>
            <?php endif; ?>
            
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('cliente.layouts.cliente', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\sethv\gaterillas-main2\resources\views/logistica/recursos/index.blade.php ENDPATH**/ ?>