<?php

namespace App\Http\Controllers;

use App\Http\Requests\VentaRequest;
use App\Models\Venta;
use App\Models\DetalleVenta;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{


    // Listar ventas
    public function index()
    {
        $ventas = Venta::with(['cliente','usuario'])->get();

        return response()->json($ventas);
    }

    // Mostrar una venta
    public function show(string $id)
    {
        $venta = Venta::with(['cliente','usuario','detalleVentas.repuesto'])
                    ->findOrFail($id);

        return response()->json($venta);
    }




    public function store(VentaRequest $request)
{
    try {

        DB::beginTransaction();

        $venta = Venta::create([
            'cliente_id' => $request->cliente_id,
            'usuario_id' => $request->usuario_id,
            'metodo_pago' => $request->metodo_pago,
            'fecha' => $request->fecha,
            'observacion' => $request->observacion,
            'total' => 0,
            'estado' => true
        ]);

        $total = 0;

        foreach ($request->detalle as $item) {

            $subtotal = ($item['cantidad'] * $item['precio_unitario']) - ($item['descuento'] ?? 0);

            DetalleVenta::create([
                'venta_id' => $venta->id,
                'repuesto_id' => $item['repuesto_id'],
                'cantidad' => $item['cantidad'],
                'precio_unitario' => $item['precio_unitario'],
                'descuento' => $item['descuento'] ?? 0,
                'subtotal' => $subtotal
            ]);

            $total += $subtotal;
        }

        $venta->update([
            'total' => $total
        ]);

        DB::commit();

        return response()->json([
            'status' => true,
            'mensaje' => 'Venta registrada correctamente.',
            'data' => $venta
        ], 201);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'status' => false,
            'mensaje' => 'Ocurrió un error al registrar la venta.',
            'error' => $e->getMessage()
        ], 500);
    }
}

    

// Función para desactivar una venta
public function destroy(string $id)
{
    try {

        DB::beginTransaction();

        // Buscar la venta
        $venta = Venta::findOrFail($id);

        // Desactivar la venta
        $venta->estado = 0;
        $venta->save();

        DB::commit();

        return response()->json([
            'status' => true,
            'mensaje' => 'Venta desactivada correctamente.',
            'data' => $venta
        ], 200);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'status' => false,
            'mensaje' => 'Error al desactivar la venta.',
            'error' => $e->getMessage()
        ], 500);
    }
}


public function activar(string $id)
{
    try {

        DB::beginTransaction();

        $venta = Venta::findOrFail($id);

        $venta->estado = 1;
        $venta->save();

        DB::commit();

        return response()->json([
            'status' => true,
            'mensaje' => 'Venta activada correctamente.',
            'data' => $venta
        ], 200);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'status' => false,
            'mensaje' => 'Error al activar la venta.',
            'error' => $e->getMessage()
        ], 500);
    }
}





}
