<?php

namespace App\Http\Controllers\Logistica;

use App\Http\Controllers\Controller;
use App\Models\OrdenEmpresarial;
use App\Models\Recurso;
use App\Models\EstadoERP;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $ordenes = OrdenEmpresarial::with('cliente')->latest()->get();
        $recursos = Recurso::query()->get();

        $inventarioTotal = $recursos->count();
        $inventarioCritico = $recursos->whereIn('estado_actual', ['Dañado', 'En mantenimiento'])->count();

        $ordenesProcesadas = $ordenes->where('estado', 'completado')->count();
        $ordenesPendientes = $ordenes->where('estado', 'pendiente')->count();
        $totalOrdenes = $ordenes->count();

        $clientesActivos = $ordenes->pluck('cliente_id')->filter()->unique()->count();

        $productosVendidos = $ordenes->sum(function ($orden) {
            return $orden->items ? $orden->items->sum('cantidad') : 0;
        });

        $ventasTotales = $ordenes->sum('total');

        $ultimos7Dias = collect(range(6, 0))->map(function ($dias) {
            return Carbon::now()->subDays($dias);
        })->values();

        $labelsChart = $ultimos7Dias->map(fn($fecha) => $fecha->format('d M'))->toArray();

        $ventasChart = $ultimos7Dias->map(function ($fecha) use ($ordenes) {
            return $ordenes
                ->filter(fn($o) => Carbon::parse($o->created_at)->isSameDay($fecha))
                ->sum('total');
        })->toArray();

        $ordenesChart = $ultimos7Dias->map(function ($fecha) use ($ordenes) {
            return $ordenes
                ->filter(fn($o) => Carbon::parse($o->created_at)->isSameDay($fecha))
                ->count();
        })->toArray();

        $topClientes = OrdenEmpresarial::with('cliente')
            ->selectRaw('cliente_id, COUNT(*) as total_ordenes, COALESCE(SUM(total),0) as total_ventas')
            ->groupBy('cliente_id')
            ->orderByDesc('total_ordenes')
            ->take(5)
            ->get();

        $ultimasOrdenes = OrdenEmpresarial::with('cliente')
            ->latest()
            ->take(5)
            ->get();

        $estadoERP = EstadoERP::first();

        if (!$estadoERP) {
            $estadoERP = new EstadoERP();
            $estadoERP->nivel = 'Intermedio';
            $estadoERP->porcentaje = 65;
        }

        return view('logistica.dashboard', compact(
            'ventasTotales',
            'ordenesProcesadas',
            'clientesActivos',
            'productosVendidos',
            'inventarioTotal',
            'inventarioCritico',
            'ordenesPendientes',
            'totalOrdenes',
            'labelsChart',
            'ventasChart',
            'ordenesChart',
            'topClientes',
            'ultimasOrdenes',
            'estadoERP'
        ));
    }
}
