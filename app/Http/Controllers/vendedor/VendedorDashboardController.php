<?php

namespace App\Http\Controllers\Vendedor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OrdenEmpresarial;
use App\Models\User;
use App\Models\MateriaPrima;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class VendedorDashboardController extends Controller
{
    public function dashboard()
    {
        $vendedorId = Auth::id(); 
        $estadosActivos = ['completado', 'procesando'];

        // KPIs
        $ventasTotales      = OrdenEmpresarial::where('usuario_id', $vendedorId)->whereIn('estado', $estadosActivos)->sum('total');
        $ordenesProcesadas  = OrdenEmpresarial::where('usuario_id', $vendedorId)->whereIn('estado', $estadosActivos)->count();
        $totalOrdenes       = OrdenEmpresarial::where('usuario_id', $vendedorId)->count();
        $ordenesPendientes  = OrdenEmpresarial::where('usuario_id', $vendedorId)->where('estado', 'pendiente')->count();
        
        $clientesActivos    = User::role('cliente')->count();
        $productosVendidos  = (int) DB::table('pedido_items')->sum('cantidad'); // Opcional: filtrar por pedidos del vendedor

        $inventarioTotal    = MateriaPrima::where('activo', true)->sum('cantidad_actual');
        $inventarioCritico  = MateriaPrima::whereRaw('cantidad_actual <= minimo')->where('activo', true)->count();

        // Gráficas
        $diasRaw = collect(range(6, 0))->map(fn($i) => now()->subDays($i)->toDateString());
        $ventasPorDia = DB::table('ordenes_empresariales')
            ->where('usuario_id', $vendedorId)
            ->whereIn('estado', $estadosActivos)
            ->where('created_at', '>=', now()->subDays(6)->format('Y-m-d') . ' 00:00:00')
            ->selectRaw('DATE(created_at) as fecha, SUM(total) as total, COUNT(*) as num_ordenes')
            ->groupByRaw('DATE(created_at)')
            ->get()
            ->keyBy(fn($row) => (string) $row->fecha);

        $labelsChart  = $diasRaw->map(fn($d) => \Carbon\Carbon::parse($d)->isoFormat('D MMM'))->values();
        $ventasChart  = $diasRaw->map(fn($d) => round((float)($ventasPorDia[(string)$d]->total ?? 0), 2))->values();
        $ordenesChart = $diasRaw->map(fn($d) => (int)($ventasPorDia[(string)$d]->num_ordenes ?? 0))->values();

        // Top clientes
        $topClientes = OrdenEmpresarial::select(
            'cliente_id',
            DB::raw('COUNT(*) as total_ordenes'),
            DB::raw('SUM(total) as total_ventas')
        )
            ->where('usuario_id', $vendedorId)
            ->whereIn('estado', $estadosActivos)
            ->groupBy('cliente_id')
            ->orderByDesc('total_ventas')
            ->limit(5)
            ->with('cliente')
            ->get();

        // Últimas órdenes
        $ultimasOrdenes = OrdenEmpresarial::with('cliente')
            ->where('usuario_id', $vendedorId)
            ->latest()
            ->limit(5)
            ->get();

        return view('vendedor/partials.dashboard_erp', compact(
            'ventasTotales', 'ordenesProcesadas', 'totalOrdenes', 'ordenesPendientes',
            'clientesActivos', 'productosVendidos', 'inventarioTotal', 'inventarioCritico',
            'labelsChart', 'ventasChart', 'ordenesChart',
            'topClientes', 'ultimasOrdenes'
        ));
    }
}