

<?php $__env->startSection('title', 'Recursos ERP'); ?>

<?php $__env->startPush('head'); ?>
<style>
    .erp-dark-wrap {
        background: radial-gradient(circle at top left, #182a8f 0%, #0b0f4f 45%, #060826 100%);
        border-radius: 24px;
        padding: 24px;
        color: #fff;
        overflow: hidden;
    }

    .erp-card {
        background: linear-gradient(135deg, rgba(43, 92, 255, .35), rgba(24, 40, 130, .45));
        border: 1px solid rgba(255, 255, 255, .10);
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, .15);
        color: #fff;
    }

    .erp-table-wrap {
        background: linear-gradient(180deg, rgba(43, 92, 255, .25), rgba(10, 18, 90, .30));
        border: 1px solid rgba(255, 255, 255, .08);
        border-radius: 18px;
        overflow: hidden;
    }

    .erp-table {
        margin-bottom: 0;
        color: #fff;
    }

    .erp-table thead th {
        background: rgba(255, 255, 255, .06);
        color: #dbe7ff;
        border: none;
        font-size: .85rem;
        font-weight: 700;
        padding: 14px;
    }

    .erp-table tbody td {
        background: transparent;
        border-color: rgba(255, 255, 255, .08);
        color: #f8fbff;
        padding: 14px;
        vertical-align: middle;
    }

    .stat-chip {
        border-radius: 999px;
        padding: 6px 12px;
        font-size: .78rem;
        font-weight: 700;
    }

    .status-pill {
        border-radius: 999px;
        padding: 6px 12px;
        font-size: .75rem;
        font-weight: 700;
        display: inline-block;
    }

    .mini-kpi {
        border-radius: 16px;
        padding: 18px;
        background: rgba(255, 255, 255, .06);
        border: 1px solid rgba(255, 255, 255, .08);
    }

    .mini-kpi .num {
        font-size: 1.5rem;
        font-weight: 800;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-boxes me-2 text-primary"></i>Recursos ERP</h4>
        <p class="text-muted small mb-0">Control de bienes y recursos del negocio de banderillas y bebidas tapioca</p>
    </div>
    <a href="<?php echo e(route('admin.erp.dashboard')); ?>" class="btn btn-outline-secondary rounded-pill">
        <i class="bi bi-arrow-left me-1"></i>Volver
    </a>
</div>

<div class="erp-dark-wrap">

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="mini-kpi">
                <div class="text-white-50 small">Total recursos</div>
                <div class="num"><?php echo e($totales['total']); ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mini-kpi">
                <div class="text-white-50 small">Disponibles</div>
                <div class="num text-info"><?php echo e($totales['disponibles']); ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mini-kpi">
                <div class="text-white-50 small">En uso</div>
                <div class="num text-success"><?php echo e($totales['en_uso']); ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mini-kpi">
                <div class="text-white-50 small">Mantenimiento</div>
                <div class="num text-warning"><?php echo e($totales['mantenimiento']); ?></div>
            </div>
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h5 class="fw-bold mb-1">Recursos Empresariales</h5>
            <div class="text-white-50 small">Equipos, mobiliario, insumos y operación distribuida entre Centro Comercial Espacio y Sucursal Norte</div>
        </div>
        <span class="stat-chip" style="background:rgba(13,202,240,.18); color:#8fe8ff;">
            <i class="bi bi-shop me-1"></i>Sistema integrado
        </span>
    </div>

    <div class="erp-table-wrap">
        <table class="table erp-table align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Recurso</th>
                    <th>Categoría</th>
                    <th>Sucursal</th>
                    <th>Responsable</th>
                    <th>Estado</th>
                    <th>Registro</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $recursos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $recurso): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="fw-bold">REC-<?php echo e(str_pad($recurso->id_recurso, 3, '0', STR_PAD_LEFT)); ?></td>
                    <td><?php echo e($recurso->nombre_bien); ?></td>
                    <td class="text-capitalize"><?php echo e($recurso->categoria); ?></td>
                    <td><?php echo e($recurso->sucursal ?? 'Principal'); ?></td>
                    <td><?php echo e($recurso->usuario->name ?? 'Sin asignar'); ?></td>
                    <td>
                        <?php
                        $estado = strtolower($recurso->estado_actual);
                        $estilos = match($estado) {
                        'disponible' => 'background:rgba(25,135,84,.18); color:#72f2ae;',
                        'en uso' => 'background:rgba(13,202,240,.18); color:#8fe8ff;',
                        'mantenimiento' => 'background:rgba(255,193,7,.18); color:#ffe08a;',
                        default => 'background:rgba(108,117,125,.20); color:#e0e0e0;',
                        };
                        ?>
                        <span class="status-pill" style="<?php echo e($estilos); ?>">
                            <?php echo e(ucfirst($recurso->estado_actual)); ?>

                        </span>
                    </td>
                    <td>
                        <?php echo e($recurso->fecha_registro ? \Carbon\Carbon::parse($recurso->fecha_registro)->format('d/m/Y') : '—'); ?>

                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="text-center text-white-50 py-4">
                        No hay recursos registrados todavía.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('administrador.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dell\OneDrive\Desktop\8vo Semestre\Neg2\Proyecto_NegII\Proyecto_NegII\resources\views/administrador/erp/recursos.blade.php ENDPATH**/ ?>