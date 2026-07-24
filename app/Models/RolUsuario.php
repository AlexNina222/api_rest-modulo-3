<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RolUsuario extends Model
{
    use HasFactory;

    protected $table = 'rol_usuario';

    protected $fillable = [
        'usuario_id',
        'rol_id',
        'estado'
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

    public function rol()
    {
        return $this->belongsTo(Rol::class);
    }
}