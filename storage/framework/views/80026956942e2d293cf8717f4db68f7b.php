

<?php $__env->startSection('content'); ?>
<div class="container mx-auto mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3" style="font-weight: 900;">Detalles de la Orden Empresarial #<?php echo e($orden->id); ?></h2>
        <a href="<?php echo e(route('logistica.ordenes.index')); ?>" class="btn btn-outline-dark rounded-pill px-4">
            &larr; Volver a Órdenes
        </a>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-6">
            <div class="card shadow-sm h-100 border-0 rounded-4">
                <div class="card-header bg-dark text-white rounded-top-4 py-3">
                    <h5 class="mb-0">Información General</h5>
                </div>
                <div class="card-body p-4">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Fecha de Registro:</span>
                            <strong><?php echo e(\Carbon\Carbon::parse($orden->created_at)->format('d/m/Y H:i')); ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Estado actual:</span>
                            <span class="badge bg-info text-dark px-3 py-2"><?php echo e($orden->estado); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">ID del Cliente:</span>
                            <strong>#<?php echo e($orden->cliente_id); ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Registrado por (Usuario):</span>
                            <strong>#<?php echo e($orden->usuario_id); ?></strong>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card shadow-sm h-100 border-0 rounded-4">
                <div class="card-header text-white py-3" style="background-color: #c51f2a;">
                    <h5 class="mb-0">Notas e Instrucciones</h5>
                </div>
                <div class="card-body p-4">
                    <p class="text-muted small mb-2">Instrucciones especiales para el área de logística o notas del vendedor:</p>
                    <div class="p-3 bg-light border rounded-3" style="min-height: 100px;">
                        <?php echo e($orden->notas ?? 'No hay notas adicionales para esta orden.'); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mt-4 border-0 rounded-4 mb-5">
        <div class="card-header bg-dark text-white rounded-top-4 py-3">
            <h5 class="mb-0">Artículos a Despachar</h5>
        </div>
        <div class="card-body text-center p-5">
            <div class="text-muted">
                <i class="fas fa-box-open fa-3x mb-3 opacity-50"></i>
                <h6>Aquí aparecerán los productos de la orden.</h6>
                <p class="small mb-0">Para mostrarlos, necesitamos conectar la tabla de items.</p>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('cliente.layouts.cliente', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\sethv\gaterillas-main2\resources\views/logistica/ordenes/show.blade.php ENDPATH**/ ?>