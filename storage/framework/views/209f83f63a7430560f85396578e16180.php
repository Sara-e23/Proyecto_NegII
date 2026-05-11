<?php $__env->startSection('title','Mis Tickets de Atención'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4" style="font-weight:900;">Mis Tickets de Atención</h1>
        <a href="<?php echo e(route('cliente.atencion.ticket.create')); ?>" class="btn btn-dark">Nuevo Ticket</a>
    </div>

    <?php if(session('success')): ?>
    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <?php if($tickets->isEmpty()): ?>
    <div class="alert alert-secondary">No tienes tickets de atención registrados.</div>
    <?php else: ?>
    <div class="list-group">
        <?php $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="list-group-item d-flex justify-content-between align-items-start">
            <div>
                <div class="fw-semibold"><?php echo e($ticket->asunto); ?></div>
                <div class="text-muted small">
                    Fecha: <?php echo e(\Carbon\Carbon::parse($ticket->created_at)->format('d/m/Y H:i')); ?> | 
                    Estado: 
                    <?php if($ticket->estado == 'Abierto'): ?>
                        <span class="badge bg-warning text-dark">Abierto</span>
                    <?php else: ?>
                        <span class="badge bg-success">Cerrado</span>
                    <?php endif; ?>
                    | Prioridad:
                    <?php if($ticket->prioridad == 'Urgente'): ?>
                        <span class="badge bg-danger text-light">Urgente</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Normal</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="text-end">
                <a href="<?php echo e(route('cliente.atencion.ticket.show', $ticket->id)); ?>" class="btn btn-outline-dark btn-sm mt-2">Ver Detalle</a>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('cliente.layouts.cliente', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\sethv\gaterillas-main2\resources\views/cliente/atencion/index.blade.php ENDPATH**/ ?>