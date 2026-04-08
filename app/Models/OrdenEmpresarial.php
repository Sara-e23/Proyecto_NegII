<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdenEmpresarial extends Model
{
    protected $table = 'ordenes_empresariales';

    protected $fillable = [
        'cliente_id',
        'usuario_id',
        'fecha',
        'estado',
        'total',
        'notas',
    ];

    protected $casts = [
        'fecha' => 'datetime',
    ];

    /* ── Relaciones ─────────────────────────────── */

    public function cliente()
    {
        return $this->belongsTo(User::class, 'cliente_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function items()
    {
        return $this->hasMany(OrdenEmpresarialItem::class, 'orden_id');
    }

    public function factura()
    {
        return $this->morphOne(Factura::class, 'facturable');
    }

    /* ── Helpers ────────────────────────────────── */

    /** Recalcula y persiste el total basado en los ítems. */
    public function recalcularTotal(): void
    {
        $subtotal = $this->items()->sum('subtotal');
        $iva = $subtotal * 0.16;
        $total = $subtotal + $iva;

        $this->update([
            'subtotal' => $subtotal,
            'iva'      => $iva,
            'total'    => $total,
        ]);
    }

    /** Color Bootstrap para badge de estado. */
    public function badgeColor(): string
    {
        return match ($this->estado) {
            'pendiente'  => 'warning',
            'procesando' => 'info',
            'completado' => 'success',
            'cancelado'  => 'danger',
            default      => 'secondary',
        };
    }

    /** Ícono Bootstrap Icons para estado. */
    public function icono(): string
    {
        return match ($this->estado) {
            'pendiente'  => 'bi-clock',
            'procesando' => 'bi-arrow-repeat',
            'completado' => 'bi-check-circle-fill',
            'cancelado'  => 'bi-x-circle-fill',
            default      => 'bi-circle',
        };
    }
}
