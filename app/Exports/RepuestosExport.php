<?php

namespace App\Exports;

use App\Models\Repuesto;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RepuestosExport implements
    FromCollection,
    WithHeadings,
    ShouldAutoSize,
    WithStyles
{
    public function collection()
    {
        return Repuesto::select(
            'id',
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
            'estado',
            'created_at',
            'updated_at'
        )->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Categoria ID',
            'Nombre',
            'Descripcion',
            'Precio Venta',
            'Stock',
            'Modelo',
            'Precio Compra',
            'Unidad Medida',
            'Marca',
            'Codigo',
            'Estado',
            'Fecha Creacion',
            'Fecha Actualizacion'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 12,
                ],
            ],
        ];
    }
}