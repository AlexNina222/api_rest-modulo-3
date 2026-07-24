<?php

namespace App\Imports;

use App\Models\Repuesto;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class RepuestosImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        Repuesto::updateOrCreate(
            ['codigo' => $row['codigo']],
            [
                'categoria_id' => $row['categoria_id'],
                'nombre' => $row['nombre'],
                'descripcion' => $row['descripcion'],
                'precio_venta' => $row['precio_venta'],
                'stock' => $row['stock'],
                'modelo' => $row['modelo'],
                'precio_compra' => $row['precio_compra'],
                'unidad_medida' => $row['unidad_medida'],
                'marca' => $row['marca'],
                'estado' => $row['estado'],
            ]
        );

        return null;
    }
}