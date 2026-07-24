<?php

namespace App\Http\Controllers;

use App\Http\Requests\RolRequest;
use App\Http\Requests\RolUpdateRequest;
use App\Models\Rol;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;




class RolController extends Controller


{


    //---------------------------------------------------------------------------------------------------
    // Función para listar los roles activos o estado 1
    public function index()
    {
        $roles = Rol::where('estado', 1)->get();

        return response()->json([
            'mensaje' => 'Lista de roles activos',
            'data' => $roles
        ], 200);
    }
    //---------------------------------------------------------------------------------------------------




    //---------------------------------------------------------------------------------------------------
    // funcion de registrar roles 
    public function store(RolRequest $request)
    {
        try {

            DB::beginTransaction();

            $rol = Rol::create([
                'descripcion' => $request->descripcion,
                'estado' => true
            ]);

            DB::commit();

            return response()->json([
                'mensaje' => 'Rol registrado correctamente.',
                'status' => true,
                'data' => $rol
            ], 201);
        } catch (ValidationException $e) {

            DB::rollBack();

            return response()->json([
                'mensaje' => 'Error de validación.',
                'status' => false,
                'errores' => $e->errors()
            ], 422);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'mensaje' => 'Ocurrió un error al registrar el rol.',
                'status' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
    //---------------------------------------------------------------------------------------------------





    //---------------------------------------------------------------------------------------------------
    // funcion de mostrar los roles por ID 
    public function show(string $id)
    {
        return response()->json(Rol::findOrFail($id), 200);
    }

    //---------------------------------------------------------------------------------------------------




    //---------------------------------------------------------------------------------------------------
    // funcion de actualizar los datos de roles 
    public function update(RolUpdateRequest $request, string $id)
    {
        try {

            DB::beginTransaction();

            $rol = Rol::findOrFail($id);

            $rol->update([
                'descripcion' => $request->descripcion,
                'estado' => $request->estado
            ]);

            DB::commit();

            return response()->json([
                'mensaje' => 'Rol actualizado correctamente.',
                'status' => true,
                'data' => $rol
            ], 200);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'mensaje' => 'Ocurrió un error al actualizar el rol.',
                'status' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
    //---------------------------------------------------------------------------------------------------




    //---------------------------------------------------------------------------------------------------
    // Función para desactivar un rol
    public function destroy(string $id)
    {
        $rol = Rol::findOrFail($id);

        $rol->estado = 0;
        $rol->save();

        return response()->json([
            'mensaje' => 'Rol desactivado correctamente',
            'data' => $rol
        ], 200);
    }
    //---------------------------------------------------------------------------------------------------






    //---------------------------------------------------------------------------------------------------
    // Función para activar un rol
    public function activar(string $id)
    {
        $rol = Rol::findOrFail($id);

        $rol->estado = 1;
        $rol->save();

        return response()->json([
            'mensaje' => 'Rol activado correctamente',
            'data' => $rol
        ], 200);
    }
    //---------------------------------------------------------------------------------------------------

}
