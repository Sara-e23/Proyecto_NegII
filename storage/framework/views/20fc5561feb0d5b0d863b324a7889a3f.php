<?php $__env->startSection('title', 'Mis Facturas'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex align-items-center mb-4">
    <h3 class="m-0 fw-bold">Mis Facturas</h3>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle m-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Folio</th>
                        <th>Fecha</th>
                        <th>Tipo de Compra</th>
                        <th>Total</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $facturas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $factura): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-4 fw-bold text-primary"><?php echo e($factura->folio); ?></td>
                        <td><?php echo e($factura->fecha->format('d/m/Y')); ?></td>
                        <td>
                            <?php if(class_basename($factura->facturable_type) === 'Pedido'): ?>
                                <span class="badge bg-success">Pedido B2C</span>
                            <?php else: ?>
                                <span class="badge bg-primary">Orden ERP</span>
                            <?php endif; ?>
                        </td>
                        <td>$<?php echo e(number_format($factura->total, 2)); ?></td>
                        <td class="text-end pe-4">
                            <form action="<?php echo e(route('cliente.facturas.send', $factura)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" type="submit">
                                    <i class="bi bi-envelope"></i> Enviar
                                </button>
                            </form>
                            <a href="<?php echo e(route('cliente.facturas.download', $factura)); ?>" class="btn btn-sm btn-outline-dark rounded-pill px-3 ms-1">
                                <i class="bi bi-download"></i> PDF
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-file-earmark-x fs-1 d-block mb-3"></i>
                            Aún no tienes facturas generadas.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($facturas->hasPages()): ?>
    <div class="card-footer bg-white border-0 py-3">
        <?php echo e($facturas->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('cliente.layouts.cliente', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\sethv\gaterillas-main2\resources\views/cliente/facturas/index.blade.php ENDPATH**/ ?>