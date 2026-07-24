<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Http\Requests\CategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;
use Illuminate\Support\Facades\DB;

class CategoriaController extends Controller
{
    //---------------------------------------------------------------------------------------------------
    // Mostrar categorias activas

    public function index()
    {
        try {

            $categorias = Categoria::where('estado', 1)->get();

            return response()->json([
                'mensaje' => 'Lista de categorías activas.',
                'data' => $categorias
            ], 200);

        } catch (\Throwable $th) {

            return response()->json([
                'mensaje' => 'Error al listar las categorías.',
                'error' => $th->getMessage(),
                'status' => false
            ], 500);

        }
    }

    //---------------------------------------------------------------------------------------------------
    // Registrar categoria

    public function store(CategoriaRequest $request)
    {
        try {

            DB::beginTransaction();

            $categoria = Categoria::create([
                'nombre' => $request->nombre,
                'descripcion' => $request->descripcion,
                'estado' => true
            ]);

            DB::commit();

            return response()->json([
                'mensaje' => 'Categoría registrada correctamente.',
                'data' => $categoria,
                'status' => true
            ], 201);

        } catch (\Throwable $th) {

            DB::rollBack();

            return response()->json([
                'mensaje' => 'Error al registrar la categoría.',
                'error' => $th->getMessage(),
                'status' => false
            ], 500);

        }
    }

    //---------------------------------------------------------------------------------------------------
    // Mostrar categoria por ID

    public function show(string $id)
    {
        try {

            $categoria = Categoria::findOrFail($id);

            return response()->json([
                'mensaje' => 'Categoría encontrada.',
                'data' => $categoria,
                'status' => true
            ], 200);

        } catch (\Throwable $th) {

            return response()->json([
                'mensaje' => 'Categoría no encontrada.',
                'error' => $th->getMessage(),
                'status' => false
            ], 404);

        }
    }

    //---------------------------------------------------------------------------------------------------
    // Actualizar categoria

    public function update(UpdateCategoriaRequest $request, string $id)
    { 
        try {

            DB::beginTransaction();

            $categoria = Categoria::findOrFail($id);

            $categoria->update($request->all());

            DB::commit();

            return response()->json([
                'mensaje' => 'Categoría actualizada correctamente.',
                'data' => $categoria,
                'status' => true
            ], 200);

        } catch (\Throwable $th) {

            DB::rollBack();

            return response()->json([
                'mensaje' => 'Error al actualizar la categoría.',
                'error' => $th->getMessage(),
                'status' => false
            ], 500);

        }
    }

    //---------------------------------------------------------------------------------------------------
    // Desactivar categoria

    public function destroy(string $id)
    {
        try {

            DB::beginTransaction();

            $categoria = Categoria::findOrFail($id);

            $categoria->estado = false;
            $categoria->save();

            DB::commit();

            return response()->json([
                'mensaje' => 'Categoría desactivada correctamente.',
                'data' => $categoria,
                'status' => true
            ], 200);

        } catch (\Throwable $th) {

            DB::rollBack();

            return response()->json([
                'mensaje' => 'Error al desactivar la categoría.',
                'error' => $th->getMessage(),
                'status' => false
            ], 500);

        }
    }

    //---------------------------------------------------------------------------------------------------
    // Activar categoria

    public function activar(string $id)
    {
        try {

            DB::beginTransaction();

            $categoria = Categoria::findOrFail($id);

            $categoria->estado = true;
            $categoria->save();

            DB::commit();

            return response()->json([
                'mensaje' => 'Categoría activada correctamente.',
                'data' => $categoria,
                'status' => true
            ], 200);

        } catch (\Throwable $th) {

            DB::rollBack();

            return response()->json([
                'mensaje' => 'Error al activar la categoría.',
                'error' => $th->getMessage(),
                'status' => false
            ], 500);

        }
    }
}