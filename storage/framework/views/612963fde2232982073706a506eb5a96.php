

<?php $__env->startSection('title','Estadísticas'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <h1 class="h4 mb-3" style="font-weight:900;">Estadísticas</h1>

    <div class="row g-3">
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <div class="text-muted small">Pedidos totales</div>
                <div class="h3 fw-bold"><?php echo e($totalPedidos); ?></div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <div class="text-muted small">Total gastado</div>
                <div class="h3 fw-bold">MX$<?php echo e(number_format($totalGastado,0)); ?></div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <div class="text-muted small">Últimos meses</div>
                <?php if(!empty($ultimosMeses) && $ultimosMeses->count()): ?>
                <?php $__currentLoopData = $ultimosMeses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mes => $valor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="d-flex justify-content-between">
                    <div class="small text-muted"><?php echo e($mes); ?></div>
                    <div class="fw-semibold">MX$<?php echo e(number_format($valor,0)); ?></div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                <div class="small text-muted">Sin datos</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('cliente.layouts.cliente', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dell\OneDrive\Desktop\8vo Semestre\Neg2\Proyecto_NegII\Proyecto_NegII\resources\views/cliente/cuenta/estadisticas.blade.php ENDPATH**/ ?>