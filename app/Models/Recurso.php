<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recurso extends Model
{
    use HasFactory;

    // 1. Le decimos a Laravel el nombre exacto de tu tabla
    protected $table = 'recursos';

    // 2. Especificamos la llave primaria porque no se llama "id"
    protected $primaryKey = 'id_recurso';

    // 3. Desactivamos los timestamps si no estás usando created_at y updated_at de Laravel
    // (En tu SQL usaste fecha_registro, así que apagamos los default)
    public $timestamps = false;

    // 4. Los campos que permitimos llenar masivamente (Seguridad)
    protected $fillable = [
        'nombre_bien',
        'categoria',
        'sucursal',
        'estado_actual',
        'usuario_id',
        'fecha_registro'
    ];

    // 5. Relación: Un recurso fue actualizado por un usuario de logística
    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id', 'id');
    }
}