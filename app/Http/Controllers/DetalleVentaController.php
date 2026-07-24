<?php

namespace App\Http\Controllers;

use App\Models\DetalleVenta;


class DetalleVentaController extends Controller
{



    // Listar detalles
    public function index()
    {
        $detalle = DetalleVenta::with(['venta','repuesto'])->get();

        return response()->json($detalle);
    }

    // Mostrar un detalle
    public function show(string $id)
    {
        $detalle = DetalleVenta::with(['venta','repuesto'])
                    ->findOrFail($id);

        return response()->json($detalle);
    }



    
   


    
}
