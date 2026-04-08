<?php $__env->startSection('title', 'Checkout | Datos'); ?>

<?php $__env->startSection('content'); ?>
<section class="py-4 py-lg-5 bg-light">
    <div class="container" style="max-width: 1100px;">

        
        <div class="d-flex flex-column flex-lg-row align-items-lg-end justify-content-between gap-2 mb-4">
            <div>
                <h1 class="h3 text-uppercase mb-1" style="font-weight:900;">Finalizar pedido</h1>
                <p class="text-muted mb-0">
                    No necesitas cuenta para navegar. Tu cuenta se crea automáticamente al pagar.
                </p>
            </div>

            <button class="btn btn-outline-dark rounded-pill px-4" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas">
                <i class="bi bi-arrow-left"></i> Volver al carrito
            </button>
        </div>

        
        <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <strong>Revisa los datos:</strong>
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($e); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        <?php endif; ?>

        <div class="row g-4">
            
            <div class="col-12 col-lg-7">
                <div class="card border-0 shadow-sm" style="border-radius: 22px;">
                    <div class="card-body p-4 p-lg-4">
                        <h2 class="h5 text-uppercase mb-3" style="font-weight:900;">Datos del cliente</h2>

                        <form method="POST" action="<?php echo e(route('public.checkout.pagar')); ?>" novalidate>
                            <?php echo csrf_field(); ?>

                            <div class="row g-3">
                                
                                <div class="col-12">
                                    <label class="form-label">Nombre completo</label>
                                    <input
                                        type="text"
                                        name="nombre"
                                        value="<?php echo e(old('nombre')); ?>"
                                        class="form-control form-control-lg <?php $__errorArgs = ['nombre'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        placeholder="Ej. Juan Pérez"
                                        maxlength="120"
                                        required>
                                    <?php $__errorArgs = ['nombre'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                
                                <div class="col-12 col-md-6">
                                    <label class="form-label">Correo</label>
                                    <input
                                        type="email"
                                        name="email"
                                        value="<?php echo e(old('email')); ?>"
                                        class="form-control form-control-lg <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        placeholder="correo@ejemplo.com"
                                        maxlength="150"
                                        required>
                                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                
                                <div class="col-12 col-md-6">
                                    <label class="form-label">Teléfono</label>
                                    <input
                                        type="tel"
                                        name="telefono"
                                        value="<?php echo e(old('telefono')); ?>"
                                        class="form-control form-control-lg <?php $__errorArgs = ['telefono'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        placeholder="Ej. 4491234567"
                                        maxlength="20"
                                        required>
                                    <?php $__errorArgs = ['telefono'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                
                                <div class="col-12 col-md-6">
                                    <label class="form-label">Sucursal</label>
                                    <select
                                        name="sucursal_id"
                                        class="form-select form-select-lg <?php $__errorArgs = ['sucursal_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        required>
                                        <option value="">Selecciona</option>
                                        <option value="1" <?php if(old('sucursal_id')==1): echo 'selected'; endif; ?>>Gaterillas Centro</option>
                                        <option value="2" <?php if(old('sucursal_id')==2): echo 'selected'; endif; ?>>Gaterillas Norte</option>
                                    </select>
                                    <?php $__errorArgs = ['sucursal_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                
                                <div class="col-12 col-md-6">
                                    <label class="form-label">Entrega</label>
                                    <select
                                        name="tipo_entrega"
                                        id="tipo_entrega"
                                        class="form-select form-select-lg <?php $__errorArgs = ['tipo_entrega'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        required>
                                        <option value="recoleccion" <?php if(old('tipo_entrega','recoleccion')==='recoleccion' ): echo 'selected'; endif; ?>>
                                            Recolección en sucursal
                                        </option>
                                        <option value="envio" <?php if(old('tipo_entrega')==='envio' ): echo 'selected'; endif; ?>>
                                            Envío a domicilio
                                        </option>
                                    </select>
                                    <?php $__errorArgs = ['tipo_entrega'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                
                                <div class="col-12" id="direccion_box" style="display:none;">
                                    <div class="border rounded-4 p-3 p-lg-4 bg-white">
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <h3 class="h6 text-uppercase mb-0" style="font-weight:900;">
                                                Dirección de entrega
                                            </h3>
                                            <span class="badge text-bg-danger rounded-pill">Solo si es envío</span>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-12 col-md-8">
                                                <label class="form-label">Calle</label>
                                                <input type="text"
                                                    name="calle"
                                                    value="<?php echo e(old('calle')); ?>"
                                                    class="form-control form-control-lg <?php $__errorArgs = ['calle'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                    maxlength="160">
                                                <?php $__errorArgs = ['calle'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                            </div>

                                            <div class="col-12 col-md-4">
                                                <label class="form-label">Número</label>
                                                <input type="text"
                                                    name="numero"
                                                    value="<?php echo e(old('numero')); ?>"
                                                    class="form-control form-control-lg <?php $__errorArgs = ['numero'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                    maxlength="20">
                                                <?php $__errorArgs = ['numero'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                            </div>

                                            <div class="col-12 col-md-6">
                                                <label class="form-label">Colonia</label>
                                                <input type="text"
                                                    name="colonia"
                                                    value="<?php echo e(old('colonia')); ?>"
                                                    class="form-control form-control-lg <?php $__errorArgs = ['colonia'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                    maxlength="120">
                                                <?php $__errorArgs = ['colonia'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                            </div>

                                            <div class="col-12 col-md-3">
                                                <label class="form-label">C.P.</label>
                                                <input type="text"
                                                    name="cp"
                                                    value="<?php echo e(old('cp')); ?>"
                                                    class="form-control form-control-lg <?php $__errorArgs = ['cp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                    maxlength="10">
                                                <?php $__errorArgs = ['cp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                            </div>

                                            <div class="col-12 col-md-3">
                                                <label class="form-label">Ciudad</label>
                                                <input type="text"
                                                    name="ciudad"
                                                    value="<?php echo e(old('ciudad','Aguascalientes')); ?>"
                                                    class="form-control form-control-lg <?php $__errorArgs = ['ciudad'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                    maxlength="120">
                                                <?php $__errorArgs = ['ciudad'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                            </div>

                                            <div class="col-12">
                                                <label class="form-label">Referencias (opcional)</label>
                                                <textarea
                                                    name="referencias"
                                                    class="form-control <?php $__errorArgs = ['referencias'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                    rows="2"
                                                    maxlength="255"
                                                    placeholder="Color de casa, entre calles, indicaciones..."><?php echo e(old('referencias')); ?></textarea>
                                                <?php $__errorArgs = ['referencias'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                
                                <div class="col-12">
                                    <div class="form-check">
                                        <input
                                            class="form-check-input <?php $__errorArgs = ['acepta_privacidad'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                            type="checkbox"
                                            value="1"
                                            id="acepta_privacidad"
                                            name="acepta_privacidad"
                                            <?php if(old('acepta_privacidad')): echo 'checked'; endif; ?>
                                            required>
                                        <label class="form-check-label" for="acepta_privacidad">
                                            Acepto el <a href="<?php echo e(route('public.aviso')); ?>">aviso de privacidad</a>.
                                        </label>
                                        <?php $__errorArgs = ['acepta_privacidad'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback d-block"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                </div>

                                
                                <div class="col-12 d-grid mt-2">
                                    <button
                                        class="btn btn-danger btn-lg rounded-pill py-3"
                                        type="submit"
                                        style="background:#c51f2a; border-color:#c51f2a;">
                                        Continuar y pagar
                                    </button>
                                </div>

                                <div class="col-12">
                                    <div class="alert alert-secondary mb-0" role="alert" style="border-radius: 16px;">
                                        <div class="d-flex gap-2">
                                            <i class="bi bi-shield-lock fs-5"></i>
                                            <div>
                                                <strong>Compra segura.</strong>
                                                <div class="small text-muted">
                                                    Tus datos se usan solo para procesar el pedido.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>

            
            <div class="col-12 col-lg-5">
                <div class="card border-0 shadow-sm" style="border-radius: 22px;">
                    <div class="card-body p-4">
                        <h2 class="h5 text-uppercase mb-3" style="font-weight:900;">Resumen</h2>

                        <div class="d-flex justify-content-between">
                            <span>Subtotal</span>
                            <strong>$<?php echo e(number_format($subtotal, 2)); ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <span>IVA (16%)</span>
                            <strong>$<?php echo e(number_format($iva, 2)); ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mt-2 d-none" id="envio_row">
                            <span>Envío</span>
                            <strong>Calculando...</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span>Total</span>
                            <strong class="fs-5">$<?php echo e(number_format($total, 2)); ?></strong>
                        </div>

                        <div class="mt-4">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-clock-history"></i>
                                <span class="small text-muted">Tiempo estimado: 20–35 min</span>
                            </div>
                            <div class="d-flex align-items-center gap-2 mt-2">
                                <i class="bi bi-geo-alt"></i>
                                <span class="small text-muted">Cobertura sujeta a zona</span>
                            </div>
                        </div>

                        <a href="<?php echo e(route('public.menu')); ?>" class="btn btn-outline-dark w-100 rounded-pill mt-4">
                            Seguir comprando
                        </a>
                    </div>
                </div>

                
                <div class="card border-0 mt-4 shadow-sm" style="border-radius: 22px;">
                    <div class="card-body p-4">
                        <h3 class="h6 text-uppercase mb-2" style="font-weight:900;">Recomendación</h3>
                        <p class="text-muted mb-0 small">
                            Verifica tu teléfono y dirección para evitar retrasos en la entrega.
                        </p>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>


<script>
    (function() {
        const tipo = document.getElementById('tipo_entrega');
        const box = document.getElementById('direccion_box');

        function toggle() {
            const isEnvio = (tipo && tipo.value === 'envio');
            if (box) box.style.display = isEnvio ? '' : 'none';
        }
        if (tipo) {
            toggle();
            tipo.addEventListener('change', toggle);
        }
    })();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('cliente.layouts.cliente', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\sethv\gaterillas-main2\resources\views/cliente/checkout/datos.blade.php ENDPATH**/ ?>