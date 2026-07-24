<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Venta extends Model
{
    use HasFactory;

    protected $table = 'ventas';

    protected $fillable = [

        'cliente_id',
        'usuario_id',
        'metodo_pago',
        'fecha',
        'observacion',
        'total',
        'estado'

    ];

    protected $casts = [

        'fecha' => 'date',
        'total' => 'decimal:2',
        'estado' => 'boolean'

    ];

    // Una venta pertenece a un cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    // Una venta pertenece a un usuario
    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

    // Una venta tiene muchos detalles
    public function detalleVentas()
    {
        return $this->hasMany(DetalleVenta::class);
    }
}