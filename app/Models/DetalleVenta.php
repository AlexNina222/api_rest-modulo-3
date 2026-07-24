<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DetalleVenta extends Model
{
    use HasFactory;

    protected $table = 'detalle_ventas';

    protected $fillable = [

        'venta_id',
        'repuesto_id',
        'cantidad',
        'precio_unitario',
        'descuento',
        'subtotal'

    ];

    protected $casts = [

        'precio_unitario' => 'decimal:2',
        'descuento' => 'decimal:2',
        'subtotal' => 'decimal:2'

    ];

    // El detalle pertenece a una venta
    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }

    // El detalle pertenece a un repuesto
    public function repuesto()
    {
        return $this->belongsTo(Repuesto::class);
    }
}