

<?php $__env->startSection('title','Registro'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row justify-content-center g-4">
        <div class="col-12 col-lg-10">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="row g-0">
                    
                    <div class="col-lg-5 d-none d-lg-block">
                        <div class="h-100 p-5 text-white"
                            style="background:linear-gradient(135deg,#c51f2a,#8f1520);min-height:540px;">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <img src="<?php echo e(asset('img/logo.png')); ?>" alt="Gaterillas" style="width:54px;height:54px;" class="rounded-circle bg-white p-1">
                                <div>
                                    <div class="text-uppercase small opacity-75">Gaterillas</div>
                                    <div class="h4 mb-0" style="font-weight:900;">Crear cuenta</div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="fw-semibold">¿Usted es?</div>
                                <div class="small opacity-75">
                                    Elige tu perfil. Cliente tiene acceso inmediato. Vendedor/Administrador requieren aprobación.
                                </div>
                            </div>

                            <div class="bg-white bg-opacity-10 rounded-4 p-3">
                                <ul class="mb-0 small">
                                    <li><strong>Cliente:</strong> compra y seguimiento de pedidos.</li>
                                    <li><strong>Vendedor:</strong> gestión y seguimiento de clientes (aprobación requerida).</li>
                                    <li><strong>Administrador:</strong> control total del sistema (aprobación requerida).</li>
                                    <li><strong>Logística:</strong> gestión de inventario y bienes (aprobación requerida).</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    
                    <div class="col-12 col-lg-7">
                        <div class="card-body p-4 p-lg-5">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                <h1 class="h4 mb-0" style="font-weight:900;">Registro</h1>
                                <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-dark rounded-pill">Ya tengo cuenta</a>
                            </div>

                            <?php if($errors->any()): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <li><?php echo e($e); ?></li> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                            <?php endif; ?>

                            <form method="POST" action="<?php echo e(route('register.post')); ?>">
                                <?php echo csrf_field(); ?>

                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label">Usted es</label>
                                        <select name="rol_solicitado" class="form-select form-select-lg" required>
                                            <option value="" disabled <?php if(old('rol_solicitado')===null): echo 'selected'; endif; ?>>Seleccione…</option>
                                            <option value="cliente" <?php if(old('rol_solicitado')==='cliente' ): echo 'selected'; endif; ?>>Cliente</option>
                                            <option value="vendedor" <?php if(old('rol_solicitado')==='vendedor' ): echo 'selected'; endif; ?>>Vendedor</option>
                                            <option value="administrador" <?php if(old('rol_solicitado')==='administrador' ): echo 'selected'; endif; ?>>Administrador</option>
                                            <option value="logistica" <?php if(old('rol_solicitado')==='logistica' ): echo 'selected'; endif; ?>>Logística</option>
                                        </select>
                                        <div class="form-text">
                                            Cliente: acceso inmediato. Vendedor, Logística y Administrador requieren aprobación del administrador.
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label class="form-label">Nombre completo</label>
                                        <input name="name" value="<?php echo e(old('name')); ?>" class="form-control form-control-lg"
                                            required maxlength="120" placeholder="Tu nombre">
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label class="form-label">Teléfono (WhatsApp)</label>
                                        <input name="telefono" value="<?php echo e(old('telefono')); ?>" class="form-control form-control-lg"
                                            maxlength="20" placeholder="4491234567">
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">Correo</label>
                                        <input type="email" name="email" value="<?php echo e(old('email')); ?>"
                                            class="form-control form-control-lg" required maxlength="150"
                                            placeholder="tucorreo@gmail.com">
                                        <div class="form-text">Usa un correo real: ahí llegarán avisos y recuperación de contraseña.</div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label class="form-label">Contraseña</label>
                                        <input type="password" name="password" class="form-control form-control-lg"
                                            required minlength="8" maxlength="64" placeholder="Mínimo 8 caracteres">
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label class="form-label">Confirmar contraseña</label>
                                        <input type="password" name="password_confirmation" class="form-control form-control-lg"
                                            required minlength="8" maxlength="64" placeholder="Repite tu contraseña">
                                    </div>

                                    <div class="col-12">
                                        <button class="btn btn-lg w-100 rounded-pill text-white"
                                            style="background:#c51f2a;border-color:#c51f2a;">
                                            Crear cuenta
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <div class="alert alert-secondary rounded-4 mt-4 mb-0">
                                <div class="small">
                                    Al registrarte como <strong>vendedor</strong>, <strong>administrador</strong> o <strong>logística</strong>,
                                    tu cuenta quedará <strong>pendiente</strong> hasta ser aprobada.
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('cliente.layouts.cliente', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dell\OneDrive\Desktop\8vo Semestre\Neg2\Proyecto_NegII\Proyecto_NegII\resources\views/auth/register.blade.php ENDPATH**/ ?>