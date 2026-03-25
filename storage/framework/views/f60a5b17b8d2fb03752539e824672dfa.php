 

<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Panel de Logística</h1>
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Bienvenido al módulo de Administración de Bienes</h5>
                    <p class="card-text">Desde aquí podrás gestionar el inventario de recursos y consultar las órdenes empresariales a despachar.</p>
                    
                    <a href="<?php echo e(route('logistica.recursos.index')); ?>" class="btn btn-primary">
                        Ir al Inventario de Bienes
                    </a>
                    <a href="<?php echo e(route('logistica.ordenes.index')); ?>" class="btn btn-outline-dark ms-2">
                        Ver Órdenes Empresariales
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('cliente.layouts.cliente', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\sethv\gaterillas-main2\resources\views/logistica/dashboard.blade.php ENDPATH**/ ?>