<?php $__env->startSection('title','Solicitudes'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 text-uppercase mb-1" style="font-weight:900;">Solicitudes de acceso</h1>
            <div class="text-muted">Aprueba o rechaza cuentas de vendedor/administrador.</div>
        </div>
        <span class="badge text-bg-dark rounded-pill px-3 py-2">
            Pendientes: <?php echo e($pendientes->count()); ?>

        </span>
    </div>

    <?php if(session('ok')): ?>
    <div class="alert alert-success"><?php echo e(session('ok')); ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm" style="border-radius:18px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Usuario</th>
                            <th>Rol</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                            <th>Fecha</th>
                            <th class="text-end pe-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $pendientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center"
                                        style="width:42px;height:42px;">
                                        <?php echo e(strtoupper(substr($u->name,0,1))); ?>

                                    </div>
                                    <div>
                                        <div class="fw-semibold"><?php echo e($u->name); ?></div>
                                        <div class="text-muted small">ID: <?php echo e($u->id); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php
                                $rol = $u->getRoleNames()->first() ?? '—';
                                ?>
                                <span class="badge rounded-pill text-bg-secondary"><?php echo e($rol); ?></span>
                            </td>
                            <td><?php echo e($u->email); ?></td>
                            <td><?php echo e($u->telefono ?? '—'); ?></td>
                            <td class="text-muted"><?php echo e($u->created_at->format('d/m/Y H:i')); ?></td>
                            <td class="text-end pe-4">
                                <div class="d-flex flex-wrap gap-2 justify-content-end">
                                    <form method="POST" action="<?php echo e(route('admin.solicitudes.approve',$u)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button class="btn btn-success rounded-pill px-3">
                                            Aprobar
                                        </button>
                                    </form>
                                    <form method="POST" action="<?php echo e(route('admin.solicitudes.reject',$u)); ?>"
                                        onsubmit="return confirm('¿Rechazar solicitud?')">
                                        <?php echo csrf_field(); ?>
                                        <button class="btn btn-outline-danger rounded-pill px-3">
                                            Rechazar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                No hay solicitudes pendientes.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('administrador.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\sethv\gaterillas-main2\resources\views/administrador/solicitudes/index.blade.php ENDPATH**/ ?>