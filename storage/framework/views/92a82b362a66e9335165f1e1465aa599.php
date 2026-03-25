<?php $__env->startSection('title','Bitácora'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1 text-uppercase" style="font-weight:900;">Bitácora de mensajes</h1>
        <div class="text-muted">Mensajes registrados por ti.</div>
    </div>
    <a href="<?php echo e(route('vendedor.clientes.index')); ?>" class="btn btn-outline-dark rounded-pill">
        <i class="bi bi-people"></i> Clientes
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body">
        <form class="d-flex gap-2" method="GET" action="<?php echo e(route('vendedor.mensajes.index')); ?>">
            <input name="q" value="<?php echo e($q); ?>" class="form-control rounded-pill" placeholder="Buscar cliente por nombre/email/teléfono">
            <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">Buscar</button>
            <a class="btn btn-outline-dark rounded-pill" href="<?php echo e(route('vendedor.mensajes.index')); ?>">Limpiar</a>
        </form>
    </div>
</div>

<div class="row g-3">
    <?php $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="fw-bold"><?php echo e($l->cliente->name ?? 'Cliente'); ?></div>
                        <div class="text-muted small"><?php echo e($l->destino ?? '—'); ?></div>
                    </div>
                    <div class="text-end">
                        <span class="badge rounded-pill text-bg-dark"><?php echo e(strtoupper($l->canal)); ?></span>
                        <span class="badge rounded-pill text-bg-secondary"><?php echo e($l->status); ?></span>
                        <div class="text-muted small mt-1"><?php echo e($l->created_at?->format('d/m/Y H:i')); ?></div>
                    </div>
                </div>

                <?php if($l->asunto): ?>
                <div class="mt-2 small"><span class="text-muted">Asunto:</span> <b><?php echo e($l->asunto); ?></b></div>
                <?php endif; ?>

                <div class="mt-2 small text-muted">Mensaje:</div>
                <div class="border rounded-4 p-2 small" style="white-space:pre-wrap;"><?php echo e($l->mensaje); ?></div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="mt-3"><?php echo e($logs->links()); ?></div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('vendedor.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\sethv\gaterillas-main2\resources\views/vendedor/mensajes/index.blade.php ENDPATH**/ ?>