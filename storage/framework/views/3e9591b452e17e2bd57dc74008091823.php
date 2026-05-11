

<?php $__env->startSection('title','Productos'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h1 class="h3 text-uppercase mb-1" style="font-weight:900;">Gestión de productos</h1>
            <div class="text-muted">Administra banderillas y tapiocas (variantes/precios).</div>
        </div>
    </div>

    <?php if(session('ok')): ?>
    <div class="alert alert-success"><?php echo e(session('ok')); ?></div>
    <?php endif; ?>

    <div class="row g-4">
        
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm" style="border-radius: 18px;">
                <div class="card-body p-4">
                    <h2 class="h5 text-uppercase mb-3" style="font-weight:900;">Crear producto</h2>

                    <form method="POST" action="<?php echo e(route('admin.productos.store')); ?>">
                        <?php echo csrf_field(); ?>

                        <label class="form-label">Tipo</label>
                        <select name="tipo" class="form-select form-select-lg mb-3" required>
                            <option value="banderilla">Banderilla</option>
                            <option value="tapioca">Tapioca</option>
                        </select>

                        <label class="form-label">Imagen (ruta en public)</label>
                        <input name="imagen" class="form-control form-control-lg mb-3" placeholder="img/productos/banderilla.jpg">

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="activo" id="activo" checked>
                            <label class="form-check-label" for="activo">Activo</label>
                        </div>

                        <button class="btn btn-danger btn-lg w-100 rounded-pill"
                            style="background:#c51f2a;border-color:#c51f2a;">
                            Crear
                        </button>
                    </form>
                </div>
            </div>

            <div class="alert alert-secondary mt-3" style="border-radius: 16px;">
                <div class="small">
                    Tip: crea el producto base (Banderilla/Tapioca) y luego agrega sus <strong>variantes</strong> con precios.
                </div>
            </div>
        </div>

        
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius: 18px;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                        <h2 class="h5 text-uppercase mb-0" style="font-weight:900;">Productos existentes</h2>
                        <span class="badge text-bg-dark rounded-pill"><?php echo e($productos->count()); ?> total</span>
                    </div>

                    <div class="row g-3">
                        <?php $__empty_1 = true; $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="col-12">
                            <div class="border rounded-4 p-3 p-lg-4">
                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-4 overflow-hidden bg-light" style="width:72px;height:72px;">
                                            <?php if($p->imagen): ?>
                                            <img src="<?php echo e(asset($p->imagen)); ?>" alt="" style="width:100%;height:100%;object-fit:cover;">
                                            <?php else: ?>
                                            <div class="d-flex align-items-center justify-content-center h-100 text-muted small">
                                                Sin foto
                                            </div>
                                            <?php endif; ?>
                                        </div>

                                        <div>
                                            <div class="text-uppercase" style="font-weight:900;">
                                                <?php echo e($p->tipo); ?>

                                                <?php if($p->activo): ?>
                                                <span class="badge text-bg-success rounded-pill ms-2">Activo</span>
                                                <?php else: ?>
                                                <span class="badge text-bg-secondary rounded-pill ms-2">Inactivo</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="text-muted small">ID: <?php echo e($p->id); ?> • Variantes: <?php echo e($p->variantes->count()); ?></div>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-wrap gap-2">
                                        
                                        <button class="btn btn-outline-dark rounded-pill" data-bs-toggle="collapse" data-bs-target="#edit-<?php echo e($p->id); ?>">
                                            Editar
                                        </button>

                                        <form method="POST" action="<?php echo e(route('admin.productos.destroy',$p)); ?>"
                                            onsubmit="return confirm('¿Eliminar producto y variantes?')">
                                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                            <button class="btn btn-danger rounded-pill"
                                                style="background:#c51f2a;border-color:#c51f2a;">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                
                                <div class="collapse mt-3" id="edit-<?php echo e($p->id); ?>">
                                    <div class="card card-body border-0 bg-light rounded-4">
                                        <form method="POST" action="<?php echo e(route('admin.productos.update',$p)); ?>">
                                            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

                                            <div class="row g-2">
                                                <div class="col-12 col-md-4">
                                                    <label class="form-label small">Tipo</label>
                                                    <select name="tipo" class="form-select" required>
                                                        <option value="banderilla" <?php if($p->tipo==='banderilla'): echo 'selected'; endif; ?>>Banderilla</option>
                                                        <option value="tapioca" <?php if($p->tipo==='tapioca'): echo 'selected'; endif; ?>>Tapioca</option>
                                                    </select>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <label class="form-label small">Imagen</label>
                                                    <input name="imagen" class="form-control" value="<?php echo e($p->imagen); ?>">
                                                </div>
                                                <div class="col-12 col-md-2 d-flex align-items-end">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="activo" value="1" id="act-<?php echo e($p->id); ?>" <?php if($p->activo): echo 'checked'; endif; ?>>
                                                        <label class="form-check-label" for="act-<?php echo e($p->id); ?>">Activo</label>
                                                    </div>
                                                </div>

                                                <div class="col-12 d-grid mt-2">
                                                    <button class="btn btn-dark rounded-pill">Guardar cambios</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                
                                <div class="mt-4">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <h3 class="h6 text-uppercase mb-0" style="font-weight:900;">Variantes</h3>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-sm align-middle mb-2">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Nombre</th>
                                                    <th>Precio</th>
                                                    <th>Stock</th>
                                                    <th>Activo</th>
                                                    <th class="text-end">Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $__empty_2 = true; $__currentLoopData = $p->variantes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                                <tr>
                                                    <td><?php echo e($v->nombre); ?></td>
                                                    <td>$<?php echo e(number_format($v->precio,2)); ?></td>
                                                    <td><?php echo e($v->stock ?? '—'); ?></td>
                                                    <td>
                                                        <?php if($v->activo): ?>
                                                        <span class="badge text-bg-success rounded-pill">Sí</span>
                                                        <?php else: ?>
                                                        <span class="badge text-bg-secondary rounded-pill">No</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="text-end">
                                                        <button class="btn btn-outline-dark btn-sm rounded-pill" data-bs-toggle="collapse" data-bs-target="#editv-<?php echo e($v->id); ?>">
                                                            Editar
                                                        </button>
                                                        <form class="d-inline" method="POST" action="<?php echo e(route('admin.variantes.destroy',$v)); ?>"
                                                            onsubmit="return confirm('¿Eliminar variante?')">
                                                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                                            <button class="btn btn-danger btn-sm rounded-pill"
                                                                style="background:#c51f2a;border-color:#c51f2a;">
                                                                Eliminar
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>

                                                <tr class="collapse" id="editv-<?php echo e($v->id); ?>">
                                                    <td colspan="5">
                                                        <div class="card card-body border-0 bg-light rounded-4">
                                                            <form method="POST" action="<?php echo e(route('admin.variantes.update',$v)); ?>">
                                                                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                                                <div class="row g-2">
                                                                    <div class="col-12 col-md-5">
                                                                        <label class="form-label small">Nombre</label>
                                                                        <input name="nombre" class="form-control" value="<?php echo e($v->nombre); ?>" required>
                                                                    </div>
                                                                    <div class="col-12 col-md-3">
                                                                        <label class="form-label small">Precio</label>
                                                                        <input name="precio" type="number" step="0.01" class="form-control" value="<?php echo e($v->precio); ?>" required>
                                                                    </div>
                                                                    <div class="col-12 col-md-2">
                                                                        <label class="form-label small">Stock</label>
                                                                        <input name="stock" type="number" class="form-control" value="<?php echo e($v->stock); ?>">
                                                                    </div>
                                                                    <div class="col-12 col-md-2 d-flex align-items-end">
                                                                        <div class="form-check">
                                                                            <input class="form-check-input" type="checkbox" name="activo" value="1" id="vact-<?php echo e($v->id); ?>" <?php if($v->activo): echo 'checked'; endif; ?>>
                                                                            <label class="form-check-label" for="vact-<?php echo e($v->id); ?>">Activo</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-12 d-grid mt-2">
                                                                        <button class="btn btn-dark rounded-pill">Guardar variante</button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                                <tr>
                                                    <td colspan="5" class="text-muted">Sin variantes aún.</td>
                                                </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>

                                    
                                    <form class="mt-2" method="POST" action="<?php echo e(route('admin.productos.variantes.store',$p)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <div class="row g-2 align-items-end">
                                            <div class="col-12 col-md-5">
                                                <label class="form-label small">Nueva variante</label>
                                                <input name="nombre" class="form-control" placeholder="Ej. Tradicional de queso" required>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <label class="form-label small">Precio</label>
                                                <input name="precio" type="number" step="0.01" class="form-control" placeholder="0.00" required>
                                            </div>
                                            <div class="col-12 col-md-2">
                                                <label class="form-label small">Stock</label>
                                                <input name="stock" type="number" class="form-control" placeholder="(opcional)">
                                            </div>
                                            <div class="col-12 col-md-2 d-grid">
                                                <button class="btn btn-danger rounded-pill"
                                                    style="background:#c51f2a;border-color:#c51f2a;">
                                                    Agregar
                                                </button>
                                            </div>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="col-12">
                            <div class="alert alert-secondary mb-0">Aún no hay productos. Crea el primero.</div>
                        </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('administrador.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dell\OneDrive\Desktop\8vo Semestre\Neg2\Proyecto_NegII\Proyecto_NegII\resources\views/administrador/productos/index.blade.php ENDPATH**/ ?>