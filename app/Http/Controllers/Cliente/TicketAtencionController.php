<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\TicketAtencion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketAtencionController extends Controller
{
    public function index()
    {
        $tickets = Auth::user()->tickets()->orderBy('created_at', 'desc')->get();
        return view('cliente.atencion.index', compact('tickets'));
    }

    public function create()
    {
        return view('cliente.atencion.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'asunto' => 'required|string|max:255',
            'mensaje' => 'required|string',
            'prioridad' => 'required|string|in:Normal,Urgente'
        ]);

        TicketAtencion::create([
            'cliente_id' => Auth::id(),
            'asunto' => $request->asunto,
            'mensaje' => $request->mensaje,
            'estado' => 'Abierto',
            'prioridad' => $request->prioridad,
        ]);

        return redirect()->route('cliente.atencion.tickets')->with('success', 'Ticket creado correctamente.');
    }

    public function show($id)
    {
        $ticket = Auth::user()->tickets()->findOrFail($id);
        return view('cliente.atencion.show', compact('ticket'));
    }
}
