<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Factura;
use Barryvdh\DomPDF\Facade\Pdf;

class FacturaController extends Controller
{
    public function index()
    {
        $facturas = auth()->user()->facturas()->latest()->paginate(10);
        return view('cliente.facturas.index', compact('facturas'));
    }

    public function download(Factura $factura)
    {
        // Comprobar autorización (admin o propietario)
        if (!auth()->user()->hasRole('administrador') && $factura->user_id !== auth()->id()) {
            abort(403, 'No autorizado');
        }

        $pdf = Pdf::loadView('facturas.pdf', compact('factura'));
        return $pdf->download('Factura_' . $factura->folio . '.pdf');
    }

    public function sendEmail(Factura $factura)
    {
        // Comprobar autorización
        if (!auth()->user()->hasRole('administrador') && $factura->user_id !== auth()->id()) {
            abort(403, 'No autorizado');
        }

        // Aquí iría la lógica de envío de correo
        // Mail::to(auth()->user()->email)->send(new FacturaMail($factura));

        return back()->with('ok', 'Factura enviada al correo (Simulación exitosa).');
    }
}
