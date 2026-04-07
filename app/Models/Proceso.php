<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proceso extends Model
{
    use HasFactory;

    protected $table = 'procesos';
    protected $primaryKey = 'id_proceso';
    public $timestamps = false;

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'progreso',
        'estado',
        'area',
        'sucursal',
        'fecha_inicio',
        'usuario_id',
        'fecha_registro',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_registro' => 'datetime',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id', 'id');
    }
}
