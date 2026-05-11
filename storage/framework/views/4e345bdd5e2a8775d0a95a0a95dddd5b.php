<?php $__env->startSection('title','Detalles del Ticket'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1 text-uppercase fw-black">Gestión de Ticket #<?php echo e($ticket->id); ?></h1>
    </div>
    <a href="<?php echo e(route('admin.atencion.tickets')); ?>" class="btn btn-outline-dark rounded-pill">
        <i class="bi bi-arrow-left"></i> Volver a Inbox
    </a>
</div>

<?php if(session('success')): ?>
<div class="alert alert-success"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="row g-4 mb-4">
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="text-uppercase mb-3 fw-black">Detalles de Contacto</div>
                <?php if($ticket->cliente): ?>
                    <p class="mb-1 fw-bold fs-5"><?php echo e($ticket->cliente->name); ?></p>
                    <p class="text-muted"><i class="bi bi-envelope"></i> <?php echo e($ticket->cliente->email); ?></p>
                    <a href="<?php echo e(route('admin.usuarios.show', $ticket->cliente->id)); ?>" class="btn btn-sm btn-outline-primary rounded-pill mt-2">
                        Ver Perfil de Cliente en CRM
                    </a>
                <?php else: ?>
                    <p class="text-muted">El usuario ha sido eliminado del sistema.</p>
                <?php endif; ?>
                <hr>
                <p><strong>Prioridad:</strong>
                    <?php if($ticket->prioridad == 'Urgente'): ?>
                        <span class="badge bg-danger text-light">Urgente</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Normal</span>
                    <?php endif; ?>
                </p>
                <p><strong>Estado:</strong> 
                    <?php if($ticket->estado == 'Abierto'): ?>
                        <span class="badge bg-warning text-dark">Abierto</span>
                    <?php else: ?>
                        <span class="badge bg-success">Cerrado</span>
                    <?php endif; ?>
                </p>
                <p><strong>Fecha de Creación:</strong> <?php echo e(\Carbon\Carbon::parse($ticket->created_at)->format('d/m/Y H:i A')); ?></p>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="text-uppercase mb-3 fw-black">El Caso</div>
                <h5 class="fw-bold mb-3">Asunto: <?php echo e($ticket->asunto); ?></h5>
                <div class="p-3 bg-light rounded shadow-sm text-dark mb-4">
                    <?php echo e($ticket->mensaje); ?>

                </div>

                <div class="text-uppercase mb-3 fw-black">Respuesta</div>
                <?php if($ticket->estado == 'Abierto'): ?>
                    <form action="<?php echo e(route('admin.atencion.ticket.responder', $ticket->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <div class="form-group mb-3">
                            <textarea name="respuesta" rows="5" class="form-control" placeholder="Escribe la respuesta al cliente corporativo/particular. Esta acción cerrará el ticket." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-dark w-100 rounded-pill">Enviar Respuesta y Cerrar Caso</button>
                    </form>
                <?php else: ?>
                    <div class="p-3 border border-success rounded bg-success-subtle opacity-75">
                        <p class="mb-0"><?php echo e($ticket->respuesta ?: 'Ticket cerrado sin respuesta registrada.'); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\sethv\gaterillas-main2\resources\views/administrador/atencion/show.blade.php ENDPATH**/ ?>