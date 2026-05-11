<?php $__env->startSection('title','Detalle de pedido'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid p-3 p-lg-4">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <div class="text-muted small">Detalle</div>
            <h1 class="h4 mb-0" style="font-weight:900;">Pedido #<?php echo e($pedido->id); ?></h1>
            <div class="text-muted small">
                <?php echo e(optional($pedido->created_at)->format('d/m/Y • h:i a')); ?>

                <?php if(!empty($pedido->sucursal)): ?>
                • <?php echo e($pedido->sucursal); ?>

                <?php endif; ?>
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="<?php echo e(route('cliente.pedidos.index')); ?>" class="btn btn-outline-dark rounded-pill">
                <i class="bi bi-arrow-left me-1"></i> Volver
            </a>

            <form method="POST" action="<?php echo e(route('cliente.pedidos.reordenar', $pedido)); ?>">
                <?php echo csrf_field(); ?>
                <button class="btn rounded-pill text-white"
                    style="background:#c51f2a;border-color:#c51f2a;">
                    <i class="bi bi-arrow-repeat me-1"></i> Volver a comprar
                </button>
            </form>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="h5 mb-3" style="font-weight:900;">Productos</div>

                    <?php $__empty_1 = true; $__currentLoopData = $pedido->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                    $img = $it->variante?->producto?->imagen ? asset($it->variante->producto->imagen) : asset('img/placeholder-food.jpg');
                    ?>

                    <div class="d-flex gap-3 align-items-start py-3 border-bottom">
                        <div class="rounded-3 overflow-hidden bg-light" style="width:72px;height:72px;flex:0 0 auto;">
                            <img src="<?php echo e($img); ?>" class="w-100 h-100" style="object-fit:cover;"
                                onerror="this.src='<?php echo e(asset('img/placeholder-food.jpg')); ?>'">
                        </div>

                        <div class="flex-grow-1">
                            <div class="fw-semibold"><?php echo e($it->nombre_producto); ?></div>
                            <div class="text-muted small">
                                $<?php echo e(number_format((float)$it->precio_unitario, 2)); ?> c/u
                            </div>

                            <div class="d-flex align-items-center justify-content-between mt-2">
                                <div class="badge rounded-pill text-bg-light text-dark">
                                    Cantidad: <?php echo e((int)$it->cantidad); ?>

                                </div>
                                <div class="fw-bold">
                                    $<?php echo e(number_format(((float)$it->precio_unitario) * (int)$it->cantidad, 2)); ?>

                                </div>
                            </div>

                            <?php if($it->variante && (!$it->variante->activo || !$it->variante->producto || !$it->variante->producto->activo)): ?>
                            <div class="text-danger small mt-2">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                Este producto ya no está disponible, se omitirá al reordenar.
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-muted">Este pedido no tiene items.</div>
                    <?php endif; ?>

                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="h5 mb-3" style="font-weight:900;">Resumen</div>

                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-bold">$<?php echo e(number_format((float)($pedido->subtotal ?? $pedido->total / 1.16), 2)); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <span class="text-muted">IVA (16%)</span>
                        <span class="fw-bold">$<?php echo e(number_format((float)($pedido->iva ?? ($pedido->total - ($pedido->total / 1.16))), 2)); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mt-2 pt-2 border-top">
                        <span class="text-muted">Total</span>
                        <span class="fw-bold">$<?php echo e(number_format((float)$pedido->total, 2)); ?></span>
                    </div>

                    <?php if(!is_null($pedido->propina)): ?>
                    <div class="d-flex justify-content-between mt-2">
                        <span class="text-muted">Propina</span>
                        <span class="fw-semibold">$<?php echo e(number_format((float)$pedido->propina, 2)); ?></span>
                    </div>
                    <?php endif; ?>

                    <hr>

                    <div class="text-muted small">
                        <div><i class="bi bi-info-circle me-1"></i> Estado: <span class="fw-semibold"><?php echo e($pedido->estado); ?></span></div>
                        <?php if(!empty($pedido->metodo_pago)): ?>
                        <div class="mt-1"><i class="bi bi-credit-card me-1"></i> Método: <span class="fw-semibold"><?php echo e($pedido->metodo_pago); ?></span></div>
                        <?php endif; ?>
                        <?php if(!empty($pedido->direccion)): ?>
                        <div class="mt-1"><i class="bi bi-geo-alt me-1"></i> Dirección: <span class="fw-semibold"><?php echo e($pedido->direccion); ?></span></div>
                        <?php endif; ?>
                        <?php if(!empty($pedido->telefono)): ?>
                        <div class="mt-1"><i class="bi bi-telephone me-1"></i> Tel: <span class="fw-semibold"><?php echo e($pedido->telefono); ?></span></div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('cliente.layouts.cliente', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\sethv\gaterillas-main2\resources\views/cliente/pedidos/show.blade.php ENDPATH**/ ?>