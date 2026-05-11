<?php $__env->startSection('title','Editar pedido'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1 text-uppercase" style="font-weight:900;">Editar pedido</h1>
        <div class="text-muted">Actualiza estado, tiempos, propina, sucursal y notas internas.</div>
    </div>

    <a href="<?php echo e(route('admin.pedidos.index')); ?>" class="btn btn-outline-dark rounded-pill">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<?php if(session('ok')): ?>
<div class="alert alert-success rounded-4"><?php echo e(session('ok')); ?></div>
<?php endif; ?>

<?php if($errors->any()): ?>
<div class="alert alert-danger rounded-4">
    <div class="fw-bold mb-1">Revisa lo siguiente:</div>
    <ul class="mb-0">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <li><?php echo e($e); ?></li> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</div>
<?php endif; ?>

<div class="row g-3">
    <div class="col-12 col-xl-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <div class="text-muted small">Pedido #<?php echo e($pedido->id); ?></div>
                        <div class="fw-bold"><?php echo e($pedido->user->name ?? 'Cliente'); ?></div>
                        <div class="text-muted small"><?php echo e($pedido->user->email ?? ''); ?></div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold" style="font-size:1.2rem;">
                            $<?php echo e(number_format(($pedido->total ?? 0) + ($pedido->propina ?? 0), 2)); ?>

                        </div>
                        <div class="text-muted small">Total + propina</div>
                    </div>
                </div>

                <hr>

                <form method="POST" action="<?php echo e(route('admin.pedidos.update', $pedido)); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label text-muted small">Estado</label>
                            <select name="estado" class="form-select rounded-pill">
                                <?php $__currentLoopData = ['recibido'=>'Recibido','en_preparacion'=>'En preparación','listo_para_recoger'=>'Listo para recoger','entregado'=>'Entregado','cancelado'=>'Cancelado','completado'=>'Completado']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k=>$v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($k); ?>" <?php if(old('estado',$pedido->estado)===$k): echo 'selected'; endif; ?>><?php echo e($v); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label text-muted small">Prioridad</label>
                            <select name="prioridad" class="form-select rounded-pill">
                                <option value="normal" <?php if(old('prioridad',$pedido->prioridad)==='normal'): echo 'selected'; endif; ?>>Normal</option>
                                <option value="alta" <?php if(old('prioridad',$pedido->prioridad)==='alta'): echo 'selected'; endif; ?>>Alta</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label text-muted small">Tiempo estimado (min)</label>
                            <input type="number" min="1" max="240" name="tiempo_estimado_min"
                                value="<?php echo e(old('tiempo_estimado_min', $pedido->tiempo_estimado_min)); ?>"
                                class="form-control rounded-pill" placeholder="Ej. 15">
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label text-muted small">Sucursal</label>
                            <select name="sucursal_id" class="form-select rounded-pill">
                                <option value="">— Selecciona —</option>
                                <?php $__currentLoopData = $sucursales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($s->id); ?>" <?php if((string)old('sucursal_id',$pedido->sucursal_id)===(string)$s->id): echo 'selected'; endif; ?>>
                                    <?php echo e($s->nombre); ?>

                                </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label text-muted small">Método de pago</label>
                            <select name="metodo_pago" class="form-select rounded-pill">
                                <option value="">—</option>
                                <?php $__currentLoopData = ['Efectivo','PayPal','Tarjeta']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($m); ?>" <?php if(old('metodo_pago',$pedido->metodo_pago)===$m): echo 'selected'; endif; ?>><?php echo e($m); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label text-muted small">Teléfono</label>
                            <input type="text" name="telefono" value="<?php echo e(old('telefono', $pedido->telefono)); ?>"
                                class="form-control rounded-pill" placeholder="Ej. 4491234567">
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label text-muted small">Propina ($)</label>
                            <input type="number" step="0.01" min="0" name="propina"
                                value="<?php echo e(old('propina', $pedido->propina)); ?>"
                                class="form-control rounded-pill" placeholder="0.00">
                        </div>

                        <div class="col-12">
                            <label class="form-label text-muted small">Dirección</label>
                            <input type="text" name="direccion" value="<?php echo e(old('direccion', $pedido->direccion)); ?>"
                                class="form-control rounded-pill" placeholder="Calle, número, colonia...">
                        </div>

                        <div class="col-12">
                            <label class="form-label text-muted small">Notas internas (solo admin)</label>
                            <textarea name="notas_internas" rows="4" class="form-control rounded-4"
                                placeholder="Ej. Sin catsup, alergias, indicaciones..."><?php echo e(old('notas_internas',$pedido->notas_internas)); ?></textarea>
                        </div>

                        <div class="col-12 d-flex justify-content-end gap-2">
                            <a href="<?php echo e(route('admin.pedidos.index')); ?>" class="btn btn-outline-dark rounded-pill">
                                Cancelar
                            </a>
                            <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">
                                <i class="bi bi-save"></i> Guardar cambios
                            </button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <div class="col-12 col-xl-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-uppercase" style="font-weight:900;">Detalle del pedido</div>
                <div class="text-muted small mb-3">Items guardados en pedido_items.</div>

                <?php if($pedido->items->count()): ?>
                <ul class="list-group list-group-flush">
                    <?php $__currentLoopData = $pedido->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold"><?php echo e($it->nombre_producto ?? ($it->variante->nombre ?? 'Producto')); ?></div>
                            <div class="text-muted small">
                                $<?php echo e(number_format($it->precio_unitario ?? 0, 2)); ?> · x<?php echo e($it->cantidad); ?>

                            </div>
                        </div>
                        <div class="fw-bold">
                            $<?php echo e(number_format(($it->precio_unitario ?? 0) * ($it->cantidad ?? 0), 2)); ?>

                        </div>
                    </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                <?php else: ?>
                <div class="alert alert-light border rounded-4 mb-0">
                    Aún no hay items registrados.
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 mt-3">
            <div class="card-body">
                <div class="text-uppercase" style="font-weight:900;">Tiempos</div>
                <div class="small text-muted mt-2">
                    <div><span class="text-muted">Creado:</span> <?php echo e($pedido->created_at?->format('d/m/Y H:i')); ?></div>
                    <div><span class="text-muted">Actualizado:</span> <?php echo e($pedido->updated_at?->format('d/m/Y H:i')); ?></div>
                    <div><span class="text-muted">Completado:</span> <?php echo e($pedido->completado_en?->format('d/m/Y H:i') ?? '—'); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('administrador.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\sethv\gaterillas-main2\resources\views/administrador/pedidos/edit.blade.php ENDPATH**/ ?>