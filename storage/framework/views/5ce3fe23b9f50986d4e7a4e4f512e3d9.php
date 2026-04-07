

<?php $__env->startSection('title','Historial de compras'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <h1 class="h4 mb-3" style="font-weight:900;">Historial de compras</h1>

    <?php if($pedidos->isEmpty()): ?>
    <div class="alert alert-secondary">No tienes compras registradas.</div>
    <?php else: ?>
    <div class="list-group">
        <?php $__currentLoopData = $pedidos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="list-group-item d-flex justify-content-between align-items-start">
            <div>
                <div class="fw-semibold">Pedido #<?php echo e($p->id); ?></div>
                <div class="text-muted small"><?php echo e(\Carbon\Carbon::parse($p->created_at)->format('d/m/Y H:i')); ?> — Estado: <?php echo e($p->estado); ?></div>
            </div>
            <div class="text-end">
                <div class="fw-semibold">MX$<?php echo e(number_format($p->total,0)); ?></div>
                <a href="<?php echo e(route('cliente.pedidos.show', $p->id)); ?>" class="btn btn-outline-dark btn-sm mt-2">Ver</a>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('cliente.layouts.cliente', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dell\OneDrive\Desktop\8vo Semestre\Neg2\Proyecto_NegII\Proyecto_NegII\resources\views/cliente/cuenta/historial.blade.php ENDPATH**/ ?>