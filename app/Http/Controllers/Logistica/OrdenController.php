<?php

namespace App\Http\Controllers\Logistica;

use App\Http\Controllers\Controller;
use App\Models\OrdenEmpresarial; // OrdenEempresarial o Pedido
use Illuminate\Http\Request;

class OrdenController extends Controller
{
    /**
     * Corresponde al endpoint GET /ordenes
     * Muestra la lista general de órdenes para que logística sepa qué hay pendiente.
     */
    public function index()
    {
        // Traemos todas las órdenes empresariales. 
        // Usamos 'with' para cargar los datos del cliente y no hacer consultas de más (Optimización ERP)
        //$ordenes = Pedido::with('cliente')->orderBy('created_at', 'desc')->get();
        $ordenes = OrdenEmpresarial::orderBy('created_at', 'desc')->get();

        return view('logistica.ordenes.index', compact('ordenes'));
    }

    /**
     * Corresponde al endpoint GET /ordenes/{id}
     * Muestra los detalles de una orden específica (los productos exactos a despachar).
     */
    public function show($id)
    {
        // Buscamos SOLAMENTE la orden a la que el usuario le dio clic
        $orden = OrdenEmpresarial::findOrFail($id);
        // La mandamos a la vista
        return view('logistica.ordenes.show', compact('orden'));
    }
}