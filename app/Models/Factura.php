<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    protected $fillable = [
        'user_id',
        'facturable_id',
        'facturable_type',
        'folio',
        'fecha',
        'subtotal',
        'iva',
        'total',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($factura) {
            if (empty($factura->folio)) {
                $factura->folio = 'F-' . strtoupper(\Illuminate\Support\Str::random(8));
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function facturable()
    {
        return $this->morphTo();
    }
}
