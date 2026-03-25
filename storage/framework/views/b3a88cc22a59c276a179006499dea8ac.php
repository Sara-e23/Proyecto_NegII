 

<?php $__env->startSection('title','Clientes'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1 text-uppercase" style="font-weight:900;">Clientes</h1>
        <div class="text-muted">Seguimiento de riesgo y preferencias.</div>
    </div>
    <a href="<?php echo e(route('vendedor.mensajes.index')); ?>" class="btn btn-outline-dark rounded-pill">
        <i class="bi bi-chat-dots"></i> Bitácora de mensajes
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body">
        <form class="row g-2 align-items-end" method="GET" action="<?php echo e(route('vendedor.clientes.index')); ?>">
            <div class="col-12 col-md-5">
                <label class="form-label small text-muted">Buscar</label>
                <input name="q" class="form-control rounded-pill" value="<?php echo e($q); ?>" placeholder="Nombre, email o teléfono">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small text-muted">Estado</label>
                <select name="estado" class="form-select rounded-pill">
                    <option value="">Todos</option>
                    <option value="success" <?php if($estado==='success' ): echo 'selected'; endif; ?>>Recurrente</option>
                    <option value="warning" <?php if($estado==='warning' ): echo 'selected'; endif; ?>>Regular</option>
                    <option value="danger" <?php if($estado==='danger' ): echo 'selected'; endif; ?>>Riesgo</option>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small text-muted">Orden</label>
                <select name="orden" class="form-select rounded-pill">
                    <option value="gastado" <?php if($orden==='gastado' ): echo 'selected'; endif; ?>>Más gastado</option>
                    <option value="pedidos" <?php if($orden==='pedidos' ): echo 'selected'; endif; ?>>Más pedidos</option>
                    <option value="reciente" <?php if($orden==='reciente' ): echo 'selected'; endif; ?>>Compra reciente</option>
                    <option value="nombre" <?php if($orden==='nombre' ): echo 'selected'; endif; ?>>Nombre</option>
                </select>
            </div>
            <div class="col-12 col-md-1 d-grid">
                <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">
                    Filtrar
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3">
    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="fw-bold"><?php echo e($u->name); ?></div>
                        <div class="text-muted small"><?php echo e($u->email); ?></div>
                        <div class="text-muted small"><?php echo e($u->telefono ?? '—'); ?></div>
                    </div>
                    <div class="text-end">
                        <span class="badge rounded-pill text-bg-<?php echo e($u->estado_badge); ?>"><?php echo e($u->estado_texto); ?></span>
                        <div class="small text-muted mt-2">Pedidos: <b><?php echo e($u->total_pedidos ?? 0); ?></b></div>
                        <div class="small text-muted">Gastado: <b>$<?php echo e(number_format($u->total_gastado ?? 0,2)); ?></b></div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a class="btn btn-outline-dark btn-sm rounded-pill" href="<?php echo e(route('vendedor.clientes.show',$u)); ?>">
                        <i class="bi bi-eye"></i> Ver cliente
                    </a>
                    <a class="btn btn-dark btn-sm rounded-pill" href="<?php echo e(route('vendedor.mensajes.create',$u)); ?>">
                        <i class="bi bi-send"></i> Mensajear
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="mt-3"><?php echo e($users->links()); ?></div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('vendedor.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\sethv\gaterillas-main2\resources\views/vendedor/clientes/index.blade.php ENDPATH**/ ?>