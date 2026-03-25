

<?php $__env->startSection('content'); ?>
<div class="container mx-auto mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-dark text-white rounded-top-4 py-3 d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Registrar Nuevo Bien</h4>
                    <a href="<?php echo e(route('logistica.recursos.index')); ?>" class="btn btn-sm btn-outline-light rounded-pill">
                        &larr; Volver
                    </a>
                </div>

                <div class="card-body p-4 p-lg-5">
                    
                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger rounded-3">
                            <ul class="mb-0 small">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('logistica.recursos.store')); ?>" method="POST">
                        <?php echo csrf_field(); ?>

                        <div class="mb-3">
                            <label for="nombre_bien" class="form-label fw-bold text-dark">Nombre del Bien</label>
                            <input type="text" class="form-control form-control-lg bg-light" id="nombre_bien" name="nombre_bien" value="<?php echo e(old('nombre_bien')); ?>" required placeholder="Ej. Camión Nissan, Laptop Dell..." maxlength="100">
                        </div>

                        <div class="mb-3">
                            <label for="categoria" class="form-label fw-bold text-dark">Categoría</label>
                            <select class="form-select form-select-lg bg-light" id="categoria" name="categoria" required>
                                <option value="" disabled <?php echo e(old('categoria') ? '' : 'selected'); ?>>Selecciona una categoría...</option>
                                <option value="Transporte" <?php echo e(old('categoria') == 'Transporte' ? 'selected' : ''); ?>>Transporte</option>
                                <option value="Equipo de cómputo" <?php echo e(old('categoria') == 'Equipo de cómputo' ? 'selected' : ''); ?>>Equipo de cómputo</option>
                                <option value="Mobiliario" <?php echo e(old('categoria') == 'Mobiliario' ? 'selected' : ''); ?>>Mobiliario</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="sucursal" class="form-label fw-bold text-dark">Sucursal Asignada</label>
                            <select class="form-select form-select-lg bg-light" id="sucursal" name="sucursal" required>
                                <option value="" disabled <?php echo e(old('sucursal') ? '' : 'selected'); ?>>Selecciona la sucursal...</option>
                                <option value="Sucursal A" <?php echo e(old('sucursal') == 'Sucursal A' ? 'selected' : ''); ?>>Sucursal A</option>
                                <option value="Sucursal B" <?php echo e(old('sucursal') == 'Sucursal B' ? 'selected' : ''); ?>>Sucursal B</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="estado_actual" class="form-label fw-bold text-dark">Estado Inicial</label>
                            <select class="form-select form-select-lg bg-light" id="estado_actual" name="estado_actual" required>
                                <option value="Disponible" <?php echo e(old('estado_actual') == 'Disponible' ? 'selected' : ''); ?>>Disponible</option>
                                <option value="En uso" <?php echo e(old('estado_actual') == 'En uso' ? 'selected' : ''); ?>>En uso</option>
                                <option value="En mantenimiento" <?php echo e(old('estado_actual') == 'En mantenimiento' ? 'selected' : ''); ?>>En mantenimiento</option>
                                <option value="Dañado" <?php echo e(old('estado_actual') == 'Dañado' ? 'selected' : ''); ?>>Dañado</option>
                            </select>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-lg text-white rounded-pill fw-bold" style="background-color: #c51f2a;">
                                <i class="fas fa-save me-2"></i> Guardar Bien en Inventario
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('cliente.layouts.cliente', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\sethv\gaterillas-main2\resources\views/logistica/recursos/create.blade.php ENDPATH**/ ?>