<?php

namespace App\Http\Controllers;

use App\Models\RolUsuario;
use App\Http\Requests\RolUsuarioRequest;
use App\Http\Requests\RolUsuarioUpdateRequest;
use Illuminate\Support\Facades\DB;


class RolUsuarioController extends Controller
{


    //---------------------------------------------------------------------------------------------------
    // Funcion listar rol_usuario activos o estado 1
    public function index()
    {
        $rolUsuarios = RolUsuario::with(['usuario', 'rol'])
            ->where('estado', 1)
            ->get();


        return response()->json([
            'mensaje' => 'Lista de roles asignados',
            'data' => $rolUsuarios
        ], 200);
    }

    //---------------------------------------------------------------------------------------------------



    //---------------------------------------------------------------------------------------------------

    // funcion de registrar rol_usuario
    public function store(RolUsuarioRequest $request)
    {
        try {

            DB::beginTransaction();

            $rolUsuario = RolUsuario::create([
                'usuario_id' => $request->usuario_id,
                'rol_id' => $request->rol_id,
                'estado' => true
            ]);

            DB::commit();

            return response()->json([
                'mensaje' => 'Rol asignado al usuario correctamente.',
                'status' => true,
                'data' => $rolUsuario
            ], 201);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'mensaje' => 'Ocurrió un error al asignar el rol.',
                'status' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    //---------------------------------------------------------------------------------------------------




    //---------------------------------------------------------------------------------------------------
    // funcion de mostrar por ID
    public function show(string $id)
    {
        return response()->json(RolUsuario::findOrFail($id), 200);
    }
    //---------------------------------------------------------------------------------------------------




    //---------------------------------------------------------------------------------------------------
    // funcion de actualizar 
    public function update(RolUsuarioUpdateRequest $request, string $id)
    {
        try {

            DB::beginTransaction();

            $rolUsuario = RolUsuario::findOrFail($id);

            $rolUsuario->update([
                'usuario_id' => $request->usuario_id,
                'rol_id' => $request->rol_id,
                'estado' => $request->estado
            ]);

            DB::commit();

            return response()->json([
                'mensaje' => 'Registro actualizado correctamente.',
                'status' => true,
                'data' => $rolUsuario
            ], 200);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'mensaje' => 'Ocurrió un error al actualizar el registro.',
                'status' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
    //---------------------------------------------------------------------------------------------------




    //---------------------------------------------------------------------------------------------------
    // función para desactivar un registro
    public function destroy(string $id)
    {
        $rolUsuario = RolUsuario::findOrFail($id);

        $rolUsuario->estado = 0;
        $rolUsuario->save();

        return response()->json([
            'mensaje' => 'Registro desactivado correctamente',
            'data' => $rolUsuario
        ], 200);
    }
    //---------------------------------------------------------------------------------------------------



    //---------------------------------------------------------------------------------------------------
    // función para activar un registro de rol_usuario
    public function activar(string $id)
    {
        $rolUsuario = RolUsuario::findOrFail($id);

        $rolUsuario->estado = 1;
        $rolUsuario->save();

        return response()->json([
            'mensaje' => 'Registro activado correctamente',
            'data' => $rolUsuario
        ], 200);
    }
    //---------------------------------------------------------------------------------------------------







}
