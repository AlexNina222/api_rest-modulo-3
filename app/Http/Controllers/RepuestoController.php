<?php

namespace App\Http\Controllers;

use App\Models\Repuesto;
use App\Http\Requests\RepuestoRequest;
use App\Http\Requests\UpdateRepuestoRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RepuestosExport;
use App\Imports\RepuestosImport;

class RepuestoController extends Controller
{
    //---------------------------------------------------------------------------------------------------
    // Mostrar repuestos activos

    public function index()
    {
        try {

            $repuestos = Repuesto::with('categoria')
                ->where('estado', 1)
                ->get();

            return response()->json([
                'mensaje' => 'Lista de repuestos activos.',
                'data' => $repuestos
            ], 200);

        } catch (\Throwable $th) {

            return response()->json([
                'mensaje' => 'Error al listar los repuestos.',
                'error' => $th->getMessage(),
                'status' => false
            ], 500);

        }
    }

    //---------------------------------------------------------------------------------------------------
    // Registrar repuesto

    public function store(RepuestoRequest $request)
    {
        try {

            DB::beginTransaction();

            $repuesto = Repuesto::create([
                'categoria_id' => $request->categoria_id,
                'nombre' => $request->nombre,
                'descripcion' => $request->descripcion,
                'precio_venta' => $request->precio_venta,
                'stock' => $request->stock,
                'modelo' => $request->modelo,
                'precio_compra' => $request->precio_compra,
                'unidad_medida' => $request->unidad_medida,
                'marca' => $request->marca,
                'codigo' => $request->codigo,
                'estado' => true
            ]);

            DB::commit();

            return response()->json([
                'mensaje' => 'Repuesto registrado correctamente.',
                'data' => $repuesto,
                'status' => true
            ], 201);

        } catch (\Throwable $th) {

            DB::rollBack();

            return response()->json([
                'mensaje' => 'Error al registrar el repuesto.',
                'error' => $th->getMessage(),
                'status' => false
            ], 500);

        }
    }

    //---------------------------------------------------------------------------------------------------
    // Mostrar repuesto por ID

    public function show(string $id)
    {
        try {

            $repuesto = Repuesto::with('categoria')->findOrFail($id);

            return response()->json([
                'mensaje' => 'Repuesto encontrado.',
                'data' => $repuesto,
                'status' => true
            ], 200);

        } catch (\Throwable $th) {

            return response()->json([
                'mensaje' => 'Repuesto no encontrado.',
                'error' => $th->getMessage(),
                'status' => false
            ], 404);

        }
    }

    //---------------------------------------------------------------------------------------------------
    // Actualizar repuesto

    public function update(UpdateRepuestoRequest $request, string $id)
    { 
            try {

            DB::beginTransaction();

            $repuesto = Repuesto::findOrFail($id);

            $repuesto->update($request->all());

            DB::commit();

            return response()->json([
                'mensaje' => 'Repuesto actualizado correctamente.',
                'data' => $repuesto,
                'status' => true
            ], 200);

        } catch (\Throwable $th) {

            DB::rollBack();

            return response()->json([
                'mensaje' => 'Error al actualizar el repuesto.',
                'error' => $th->getMessage(),
                'status' => false
            ], 500);

        }
    }

    //---------------------------------------------------------------------------------------------------
    // Desactivar repuesto

    public function destroy(string $id)
    {
        try {

            DB::beginTransaction();

            $repuesto = Repuesto::findOrFail($id);

            $repuesto->estado = false;
            $repuesto->save();

            DB::commit();

            return response()->json([
                'mensaje' => 'Repuesto desactivado correctamente.',
                'data' => $repuesto,
                'status' => true
            ], 200);

        } catch (\Throwable $th) {

            DB::rollBack();

            return response()->json([
                'mensaje' => 'Error al desactivar el repuesto.',
                'error' => $th->getMessage(),
                'status' => false
            ], 500);

        }
    }

    //---------------------------------------------------------------------------------------------------
    // Activar repuesto

    public function activar(string $id)
    {
        try {

            DB::beginTransaction();

            $repuesto = Repuesto::findOrFail($id);

            $repuesto->estado = true;
            $repuesto->save();

            DB::commit();

            return response()->json([
                'mensaje' => 'Repuesto activado correctamente.',
                'data' => $repuesto,
                'status' => true
            ], 200);

        } catch (\Throwable $th) {

            DB::rollBack();

            return response()->json([
                'mensaje' => 'Error al activar el repuesto.',
                'error' => $th->getMessage(),
                'status' => false
            ], 500);

        }
    }

    //---------------------------------------------------------------------------------------------------
    // Exportar Excel

    public function exportar()
    {
                return Excel::download(
            new RepuestosExport,
            'repuestos.xlsx'
        );
    }

    //---------------------------------------------------------------------------------------------------
    // Importar Excel

    public function importar(Request $request)
    {
        try {

            $request->validate([
                'archivo' => 'required|mimes:xlsx,xls'
            ], [
                'archivo.required' => 'Debe seleccionar un archivo.',
                'archivo.mimes' => 'El archivo debe ser Excel.'
            ]);

            DB::beginTransaction();

            Excel::import(
                new RepuestosImport,
                $request->file('archivo')
            );

            DB::commit();

            return response()->json([
                'mensaje' => 'Repuestos importados correctamente.',
                'status' => true
            ], 200);

        } catch (\Throwable $th) {

            DB::rollBack();

            return response()->json([
                'mensaje' => 'Error al importar el archivo.',
                'error' => $th->getMessage(),
                'status' => false
            ], 500);

        }
    }
}