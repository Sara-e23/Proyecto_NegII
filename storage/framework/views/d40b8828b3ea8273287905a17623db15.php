<?php $__env->startSection('title','Tickets de Atención al Cliente'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-uppercase fw-black">Atención al Cliente (CRM)</h1>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle text-nowrap">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Asunto</th>
                        <th>Prioridad</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>#<?php echo e($ticket->id); ?></td>
                        <td>
                            <?php if($ticket->cliente): ?>
                                <a href="<?php echo e(route('admin.usuarios.show', $ticket->cliente->id)); ?>" class="text-decoration-none fw-semibold">
                                    <?php echo e($ticket->cliente->name); ?>

                                </a>
                            <?php else: ?>
                                <span class="text-muted">Cliente Eliminado</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e(\Illuminate\Support\Str::limit($ticket->asunto, 40)); ?></td>
                        <td>
                            <?php if($ticket->prioridad == 'Urgente'): ?>
                                <span class="badge bg-danger text-light">Urgente</span>
                            <?php else: ?>
                                <span class="badge border border-secondary text-secondary">Normal</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($ticket->estado == 'Abierto'): ?>
                                <span class="badge bg-warning text-dark">Abierto</span>
                            <?php else: ?>
                                <span class="badge bg-success">Cerrado</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e(\Carbon\Carbon::parse($ticket->created_at)->format('d/m/Y H:i')); ?></td>
                        <td>
                            <a href="<?php echo e(route('admin.atencion.ticket.show', $ticket->id)); ?>" class="btn btn-sm btn-outline-dark rounded-pill shadow-sm">
                                Gestor <i class="bi bi-arrow-right"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            No hay tickets registrados.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            <?php echo e($tickets->links('pagination::bootstrap-5')); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\sethv\gaterillas-main2\resources\views/administrador/atencion/index.blade.php ENDPATH**/ ?>