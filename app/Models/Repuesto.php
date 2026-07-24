<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Repuesto extends Model
{
    use HasFactory;

    protected $table = 'repuestos';

    protected $fillable = [
        'categoria_id',
        'nombre',
        'descripcion',
        'precio_venta',
        'stock',
        'modelo',
        'precio_compra',
        'unidad_medida',
        'marca',
        'codigo',
        'estado'
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
}