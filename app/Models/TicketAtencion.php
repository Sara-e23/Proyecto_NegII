<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketAtencion extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'asunto',
        'mensaje',
        'estado',
        'prioridad',
        'respuesta'
    ];

    public function cliente()
    {
        return $this->belongsTo(User::class, 'cliente_id');
    }
}
