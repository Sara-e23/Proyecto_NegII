<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Logística'); ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f5f6f8;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .topbar {
            background: linear-gradient(90deg, #232323 0%, #2d2d2d 100%);
            min-height: 76px;
            border-bottom: 1px solid rgba(255, 255, 255, .06);
        }

        .brand-title {
            font-size: 2rem;
            font-weight: 900;
            color: #fff;
            letter-spacing: .02em;
        }

        .layout-shell {
            min-height: calc(100vh - 76px);
        }

        .sidebar {
            width: 320px;
            background: #fff;
            border-right: 1px solid #e7e7e7;
            min-height: calc(100vh - 76px);
        }

        .content-area {
            flex: 1;
            padding: 2rem;
        }

        .sidebar-section-title {
            font-size: .8rem;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: #7b8190;
            margin: 1.25rem 0 .75rem;
        }

        .sidebar-link {
            border: 1px solid #ececec;
            border-radius: 1.4rem;
            padding: 1rem 1.1rem;
            color: #111827;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: .85rem;
            transition: all .15s ease;
            background: #fff;
        }

        .sidebar-link:hover {
            background: #f8fafc;
            color: #111827;
            transform: translateY(-1px);
        }

        .sidebar-link.active {
            background: #0d6efd;
            color: #fff;
            border-color: #0d6efd;
            box-shadow: 0 8px 20px rgba(13, 110, 253, .18);
        }

        .sidebar-link.active .sidebar-chevron,
        .sidebar-link.active .sidebar-icon {
            color: #fff !important;
        }

        .sidebar-link .sidebar-text {
            display: flex;
            align-items: center;
            gap: .85rem;
            font-weight: 700;
            font-size: 1rem;
        }

        .sidebar-icon {
            font-size: 1.25rem;
            color: #111827;
        }

        .sidebar-chevron {
            color: #6b7280;
            font-size: 1.1rem;
        }

        .logout-btn {
            background: #c61f2c;
            color: #fff;
            border: none;
            border-radius: 999px;
            padding: 1rem 1.2rem;
            width: 100%;
            font-weight: 700;
        }

        .logout-btn:hover {
            background: #b21b26;
            color: #fff;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                border-right: none;
                border-bottom: 1px solid #e7e7e7;
            }

            .layout-shell {
                flex-direction: column;
            }

            .content-area {
                padding: 1rem;
            }
        }
    </style>

    <?php echo $__env->yieldPushContent('head'); ?>
</head>

<body>
    <header class="topbar d-flex align-items-center justify-content-between px-4">
        <div class="brand-title">LOGÍSTICA</div>

        <div class="d-flex align-items-center gap-3">
            <span class="badge rounded-pill text-dark bg-light px-3 py-2">
                <?php echo e(auth()->user()->name ?? 'Usuario'); ?>

            </span>

            <form method="POST" action="<?php echo e(route('logout')); ?>" class="m-0">
                <?php echo csrf_field(); ?>
                <button class="btn btn-danger rounded-pill px-4">
                    <i class="bi bi-box-arrow-right me-1"></i> Salir
                </button>
            </form>
        </div>
    </header>

    <div class="d-flex layout-shell">
        <aside class="sidebar p-4">
            <?php echo $__env->make('logistica.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </aside>

        <main class="content-area">
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html><?php /**PATH C:\Users\Dell\OneDrive\Desktop\8vo Semestre\Neg2\Proyecto_NegII\Proyecto_NegII\resources\views/logistica/layouts/app.blade.php ENDPATH**/ ?>