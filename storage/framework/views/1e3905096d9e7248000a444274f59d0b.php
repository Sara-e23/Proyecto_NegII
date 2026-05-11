<?php $__env->startSection('title','Crear Ticket'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4" style="font-weight:900;">Abrir Nuevo Ticket</h1>
        <a href="<?php echo e(route('cliente.atencion.tickets')); ?>" class="btn btn-outline-secondary">Regresar</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="<?php echo e(route('cliente.atencion.ticket.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="asunto" class="form-label fw-bold">Asunto</label>
                        <input type="text" class="form-control" id="asunto" name="asunto" placeholder="Ej. Problema con mi pedido..." required>
                    </div>
                    <div class="col-md-6">
                        <label for="prioridad" class="form-label fw-bold">Prioridad</label>
                        <select class="form-select" id="prioridad" name="prioridad" required>
                            <option value="Normal" selected>Normal</option>
                            <option value="Urgente">Urgente</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="mensaje" class="form-label fw-bold">Mensaje</label>
                    <textarea class="form-control" id="mensaje" name="mensaje" rows="5" placeholder="Describe tu caso detalladamente..." required></textarea>
                </div>
                <button type="submit" class="btn btn-dark w-100 fw-bold">Enviar Información</button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('cliente.layouts.cliente', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\sethv\gaterillas-main2\resources\views/cliente/atencion/create.blade.php ENDPATH**/ ?>