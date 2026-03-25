<?php

namespace App\Http\Controllers\Logistica;

use App\Http\Controllers\Controller;
use App\Models\Recurso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Para saber quién está logueado

class RecursoController extends Controller
{
    // Mostrar el inventario de bienes
    public function index()
    {
        // Traemos todos los recursos y cargamos el usuario que lo modificó por última vez
        $recursos = Recurso::with('usuario')->get();
        
        // Retornamos una vista Blade (que crearemos después)
        return view('logistica.recursos.index', compact('recursos'));
    }

    // Muestra el formulario para registrar un nuevo bien
    public function create()
    {
        return view('logistica.recursos.create');
    }

    // Recibe los datos del formulario y los guarda en la Base de Datos
    public function store(Request $request)
    {
        // 1. Validamos que el usuario no mande datos vacíos o inventados
        $request->validate([
            'nombre_bien' => 'required|string|max:100',
            'categoria' => 'required|in:Transporte,Equipo de cómputo,Mobiliario',
            'sucursal' => 'required|in:Sucursal A,Sucursal B',
            'estado_actual' => 'required|in:Disponible,En uso,En mantenimiento,Dañado'
        ]);

        // 2. Creamos el nuevo recurso en la base de datos
        $recurso = new Recurso();
        $recurso->nombre_bien = $request->nombre_bien;
        $recurso->categoria = $request->categoria;
        $recurso->sucursal = $request->sucursal;
        $recurso->estado_actual = $request->estado_actual;
        
        // 3. Trazabilidad: Guardamos quién lo registró
        $recurso->usuario_id = Auth::id(); 
        
        $recurso->save();

        // 4. Redirigimos a la tabla con un mensaje de éxito
        return redirect()->route('logistica.recursos.index')
                         ->with('success', '¡El nuevo bien fue registrado exitosamente!');
    }

    // Actualizar la sucursal o el estado (El equivalente al PUT que hablábamos)
    public function update(Request $request, $id_recurso)
    {
        // 1. Validar que la petición traiga la sucursal y el estado correctos
        $request->validate([
            'sucursal' => 'required|in:Sucursal A,Sucursal B',
            'estado_actual' => 'required|in:Disponible,En uso,En mantenimiento,Dañado'
        ]);

        // 2. Buscar el recurso en la base de datos
        $recurso = Recurso::findOrFail($id_recurso);

        // 3. Actualizar los valores
        $recurso->sucursal = $request->sucursal;
        $recurso->estado_actual = $request->estado_actual;
        
        // 4. Guardar qué usuario de logística hizo el movimiento (Trazabilidad)
        $recurso->usuario_id = Auth::id(); 
        
        // 5. Guardar en la base de datos
        $recurso->save();

        // 6. Redirigir de vuelta a la tabla con un mensaje de éxito
        return redirect()->route('logistica.recursos.index')
                         ->with('success', 'El estado del bien ha sido actualizado correctamente.');
    }
}