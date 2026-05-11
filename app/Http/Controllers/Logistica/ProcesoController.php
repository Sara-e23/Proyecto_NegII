<?php

namespace App\Http\Controllers\Logistica;

use App\Http\Controllers\Controller;
use Illuminate\Support\Collection;

class ProcesoController extends Controller
{
    public function index()
    {
        $procesos = collect([
            (object)[
                'codigo' => 'LOG-001',
                'nombre' => 'Recepción de mercancía',
                'descripcion' => 'Ingreso, validación y registro de bienes recibidos.',
                'estado' => 'activo',
                'progreso' => 75,
                'area' => 'Inventario',
                'fecha_inicio' => now()->subDays(4),
                'sucursal' => 'Sucursal A',
            ],
            (object)[
                'codigo' => 'LOG-002',
                'nombre' => 'Traslado entre sucursales',
                'descripcion' => 'Movimiento interno de recursos entre almacenes y sucursales.',
                'estado' => 'pendiente',
                'progreso' => 35,
                'area' => 'Distribución',
                'fecha_inicio' => now()->subDays(2),
                'sucursal' => 'Sucursal B',
            ],
            (object)[
                'codigo' => 'LOG-003',
                'nombre' => 'Mantenimiento de equipos',
                'descripcion' => 'Seguimiento de bienes en reparación o mantenimiento preventivo.',
                'estado' => 'completado',
                'progreso' => 100,
                'area' => 'Soporte',
                'fecha_inicio' => now()->subDays(8),
                'sucursal' => 'Sucursal A',
            ],
            (object)[
                'codigo' => 'LOG-004',
                'nombre' => 'Asignación de recursos',
                'descripcion' => 'Entrega de bienes al personal o a áreas operativas.',
                'estado' => 'activo',
                'progreso' => 60,
                'area' => 'Operación',
                'fecha_inicio' => now()->subDay(),
                'sucursal' => 'Sucursal Norte',
            ],
            (object)[
                'codigo' => 'LOG-005',
                'nombre' => 'Auditoría de inventario',
                'descripcion' => 'Validación física y lógica de existencias registradas.',
                'estado' => 'pausado',
                'progreso' => 45,
                'area' => 'Control',
                'fecha_inicio' => now()->subDays(6),
                'sucursal' => 'Matriz',
            ],
        ]);

        $stats = [
            'total' => $procesos->count(),
            'activos' => $procesos->where('estado', 'activo')->count(),
            'pendientes' => $procesos->where('estado', 'pendiente')->count(),
            'completados' => $procesos->where('estado', 'completado')->count(),
        ];

        return view('logistica.procesos.index', compact('procesos', 'stats'));
    }
}
