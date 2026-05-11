<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura <?php echo e($factura->folio); ?></title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 14px; color: #333; }
        .header { width: 100%; border-bottom: 2px solid #c51f2a; padding-bottom: 20px; margin-bottom: 20px; }
        .header td { vertical-align: top; }
        .logo { width: 150px; }
        .title { text-align: right; color: #c51f2a; }
        .info-box { width: 100%; margin-bottom: 30px; }
        .info-box td { vertical-align: top; width: 50%; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .table th, .table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .table th { background-color: #f8f9fa; color: #333; }
        .table .text-right { text-align: right; }
        .totals { width: 100%; }
        .totals td { padding: 5px 10px; }
        .totals .total-row td { font-weight: bold; border-top: 2px solid #333; }
        .footer { position: fixed; bottom: -30px; width: 100%; text-align: center; font-size: 11px; color: #777; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td>
                <h1>Gaterillas</h1>
                <p>Dirección de Gaterillas<br>Ciudad, Estado<br>contacto@gaterillas.com</p>
            </td>
            <td class="title">
                <h2>FACTURA / NOTA</h2>
                <p>Folio: <strong><?php echo e($factura->folio); ?></strong><br>
                Fecha: <?php echo e($factura->fecha->format('d/m/Y')); ?></p>
            </td>
        </tr>
    </table>

    <table class="info-box">
        <tr>
            <td>
                <strong>Facturado a:</strong><br>
                <?php echo e($factura->user->name); ?><br>
                <?php echo e($factura->user->email); ?><br>
                <?php echo e($factura->user->phone ?? ''); ?>

            </td>
            <td style="text-align: right">
                <strong>Detalles de la compra:</strong><br>
                Tipo: <?php echo e(class_basename($factura->facturable_type) === 'Pedido' ? 'Pedido Cliente' : 'Orden Empresarial'); ?><br>
                ID Referencia: #<?php echo e($factura->facturable_id); ?>

            </td>
        </tr>
    </table>

    <table class="table">
        <thead>
            <tr>
                <th>Descripción</th>
                <th class="text-right">Cantidad</th>
                <th class="text-right">Precio Unitario</th>
                <th class="text-right">Importe</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $factura->facturable->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e(class_basename($factura->facturable_type) === 'Pedido' ? $item->productoVariante->nombre ?? 'Producto' : $item->nombre_producto); ?>

                <?php if(class_basename($factura->facturable_type) === 'Pedido' && $item->producto): ?>
                    (<?php echo e($item->producto->nombre); ?>)
                <?php endif; ?>
                </td>
                <td class="text-right"><?php echo e($item->cantidad); ?></td>
                <td class="text-right">$<?php echo e(number_format($item->precio_unitario, 2)); ?></td>
                <td class="text-right">$<?php echo e(number_format($item->cantidad * $item->precio_unitario, 2)); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php if(class_basename($factura->facturable_type) === 'Pedido' && $factura->facturable->propina > 0): ?>
            <tr>
                <td>Propina</td>
                <td class="text-right">1</td>
                <td class="text-right">$<?php echo e(number_format($factura->facturable->propina, 2)); ?></td>
                <td class="text-right">$<?php echo e(number_format($factura->facturable->propina, 2)); ?></td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td style="width: 60%"></td>
            <td style="width: 20%; text-align: right"><strong>Subtotal:</strong></td>
            <td style="width: 20%; text-align: right">$<?php echo e(number_format($factura->subtotal, 2)); ?></td>
        </tr>
        <tr>
            <td></td>
            <td style="text-align: right"><strong>IVA (16%):</strong></td>
            <td style="text-align: right">$<?php echo e(number_format($factura->iva, 2)); ?></td>
        </tr>
        <tr class="total-row">
            <td></td>
            <td style="text-align: right"><strong>TOTAL:</strong></td>
            <td style="text-align: right">$<?php echo e(number_format($factura->total, 2)); ?></td>
        </tr>
    </table>

    <div class="footer">
        Comprobante de compra generado electrónicamente. No es un CFDI válido para deducción fiscal.
    </div>
</body>
</html>
<?php /**PATH C:\Users\sethv\gaterillas-main2\resources\views/facturas/pdf.blade.php ENDPATH**/ ?>