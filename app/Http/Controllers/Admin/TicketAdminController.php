<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TicketAtencion;
use Illuminate\Http\Request;

class TicketAdminController extends Controller
{
    public function index()
    {
        // View all tickets, maybe paginate
        $tickets = TicketAtencion::with('cliente')->orderBy('created_at', 'desc')->paginate(15);
        return view('administrador.atencion.index', compact('tickets'));
    }

    public function show($id)
    {
        $ticket = TicketAtencion::with('cliente')->findOrFail($id);
        return view('administrador.atencion.show', compact('ticket'));
    }

    public function responder(Request $request, $id)
    {
        $request->validate([
            'respuesta' => 'required|string'
        ]);

        $ticket = TicketAtencion::findOrFail($id);
        $ticket->update([
            'respuesta' => $request->respuesta,
            'estado' => 'Cerrado'
        ]);

        return redirect()->route('admin.atencion.ticket.show', $ticket->id)->with('success', 'Respuesta enviada el ticket ha sido cerrado.');
    }
}
