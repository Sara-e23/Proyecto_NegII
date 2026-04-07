

<?php $__env->startSection('title','Pedidos'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1 text-uppercase" style="font-weight:900;">Pedidos</h1>
        <div class="text-muted">Gestión de pedidos, filtros y estados.</div>
    </div>

    <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-outline-dark rounded-pill">
        <i class="bi bi-arrow-left"></i> Panel
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body">
        <form class="row g-2 align-items-end" method="GET" action="<?php echo e(route('admin.pedidos.index')); ?>">
            <div class="col-12 col-md-3">
                <label class="form-label small text-muted">Buscar (id, cliente, email, teléfono)</label>
                <input type="text" name="buscar" value="<?php echo e(request('buscar')); ?>" class="form-control rounded-pill" placeholder="Ej. 12, Juan, correo...">
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small text-muted">Estado</label>
                <select name="estado" class="form-select rounded-pill">
                    <option value="">Todos</option>
                    <?php $__currentLoopData = ['recibido'=>'Recibido','en_preparacion'=>'En preparación','listo_para_recoger'=>'Listo','entregado'=>'Entregado','cancelado'=>'Cancelado','completado'=>'Completado']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k=>$v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($k); ?>" <?php if(request('estado')===$k): echo 'selected'; endif; ?>><?php echo e($v); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small text-muted">Prioridad</label>
                <select name="prioridad" class="form-select rounded-pill">
                    <option value="">Todas</option>
                    <option value="normal" <?php if(request('prioridad')==='normal' ): echo 'selected'; endif; ?>>Normal</option>
                    <option value="alta" <?php if(request('prioridad')==='alta' ): echo 'selected'; endif; ?>>Alta</option>
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small text-muted">Sucursal</label>
                <select name="sucursal_id" class="form-select rounded-pill">
                    <option value="">Todas</option>
                    <?php $__currentLoopData = $sucursales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($s->id); ?>" <?php if((string)request('sucursal_id')===(string)$s->id): echo 'selected'; endif; ?>><?php echo e($s->nombre); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small text-muted">Pago</label>
                <select name="metodo_pago" class="form-select rounded-pill">
                    <option value="">Todos</option>
                    <?php $__currentLoopData = ['Efectivo','PayPal','Tarjeta']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($m); ?>" <?php if(request('metodo_pago')===$m): echo 'selected'; endif; ?>><?php echo e($m); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-6 col-md-1">
                <label class="form-label small text-muted">Desde</label>
                <input type="date" name="desde" value="<?php echo e(request('desde')); ?>" class="form-control rounded-pill">
            </div>

            <div class="col-6 col-md-1">
                <label class="form-label small text-muted">Hasta</label>
                <input type="date" name="hasta" value="<?php echo e(request('hasta')); ?>" class="form-control rounded-pill">
            </div>

            <div class="col-12 d-flex gap-2 justify-content-end mt-2">
                <a href="<?php echo e(route('admin.pedidos.index')); ?>" class="btn btn-outline-dark rounded-pill">Limpiar</a>
                <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">
                    <i class="bi bi-search"></i> Filtrar
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3">
    <?php $__empty_1 = true; $__currentLoopData = $pedidos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <?php
    $estadoColor = match($p->estado) {
    'recibido' => 'secondary',
    'en_preparacion' => 'warning',
    'listo_para_recoger' => 'info',
    'entregado' => 'primary',
    'completado' => 'success',
    'cancelado' => 'danger',
    default => 'dark',
    };
    $prioridadColor = $p->prioridad === 'alta' ? 'danger' : 'dark';
    ?>

    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="text-muted small">Pedido #<?php echo e($p->id); ?></div>
                        <div class="fw-bold"><?php echo e($p->user->name ?? 'Cliente'); ?></div>
                        <div class="text-muted small"><?php echo e($p->user->email ?? ''); ?></div>
                    </div>

                    <div class="text-end">
                        <span class="badge rounded-pill text-bg-<?php echo e($estadoColor); ?>"><?php echo e(str_replace('_',' ', $p->estado)); ?></span>
                        <span class="badge rounded-pill text-bg-<?php echo e($prioridadColor); ?>"><?php echo e(strtoupper($p->prioridad ?? 'normal')); ?></span>
                        <div class="mt-2 fw-bold" style="font-size:1.1rem;">
                            $<?php echo e(number_format(($p->total ?? 0) + ($p->propina ?? 0), 2)); ?>

                        </div>
                        <div class="text-muted small">Total + propina</div>
                    </div>
                </div>

                <hr>

                <div class="row g-2 small">
                    <div class="col-12 col-md-6">
                        <div class="text-muted">Sucursal</div>
                        <div class="fw-semibold"><?php echo e($p->sucursal->nombre ?? '—'); ?></div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="text-muted">Pago</div>
                        <div class="fw-semibold"><?php echo e($p->metodo_pago ?? '—'); ?></div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="text-muted">Teléfono</div>
                        <div class="fw-semibold"><?php echo e($p->telefono ?? '—'); ?></div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="text-muted">Fecha</div>
                        <div class="fw-semibold"><?php echo e($p->created_at?->format('d/m/Y H:i')); ?></div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a class="btn btn-outline-dark rounded-pill btn-sm" href="<?php echo e(route('admin.pedidos.edit', $p)); ?>">
                        <i class="bi bi-pencil-square"></i> Editar
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="col-12">
        <div class="alert alert-light border rounded-4 shadow-sm">
            No hay pedidos todavía.
        </div>
    </div>
    <?php endif; ?>
</div>

<div class="mt-3">
    <?php echo e($pedidos->links()); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('administrador.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dell\OneDrive\Desktop\8vo Semestre\Neg2\Proyecto_NegII\Proyecto_NegII\resources\views/administrador/pedidos/index.blade.php ENDPATH**/ ?>