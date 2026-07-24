<?php

namespace App\Http\Controllers;

use App\Http\Requests\UsuarioRequest;
use App\Http\Requests\UsuarioUpdateRequest;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;



class UsuarioController extends Controller
{


    //---------------------------------------------------------------------------------------------------

    //mostrar todos los usuarios que tengan el estado 1

    public function index()
    {
        $usuario = Usuario::where('estado', 1)->get();

        return response()->json([
            'mensaje' => 'Lista de usuarios activos',
            'data' => $usuario
        ], 200);
    }

    //---------------------------------------------------------------------------------------------------



    //---------------------------------------------------------------------------------------------------
    // Login con Sanctum
    public function login(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
            'contraseña' => 'required'
        ]);

        $usuario = Usuario::where('correo', $request->correo)->first();

        if (!$usuario || !Hash::check($request->contraseña, $usuario->contraseña)) {

            return response()->json([
                'mensaje' => 'Correo o contraseña incorrectos'
            ], 401);
        }

        // Elimina tokens anteriores (opcional)
        $usuario->tokens()->delete();

        // Crear nuevo token
        $token = $usuario->createToken('api-token')->plainTextToken;

        return response()->json([
            'mensaje' => 'Login correcto',
            'token' => $token,
            'usuario' => $usuario
        ], 200);
    }
    //---------------------------------------------------------------------------------------------------



    //---------------------------------------------------------------------------------------------------
    //funcion de registrar usuarios 
    public function store(UsuarioRequest $request)
    {
        try {

            DB::beginTransaction();

            $usuario = Usuario::create([
                'nombres' => $request->nombres,
                'apellidos' => $request->apellidos,
                'correo' => $request->correo,
                'contraseña' => Hash::make($request->contraseña),
                'estado' => true
            ]);

            DB::commit();

            return response()->json([
                'mensaje' => 'Usuario registrado correctamente.',
                'status' => true,
                'data' => $usuario
            ], 201);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'mensaje' => 'Ocurrió un error al registrar el usuario.',
                'status' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    //---------------------------------------------------------------------------------------------------



    //---------------------------------------------------------------------------------------------------
    // funcion de mostrar usuario por ID
    public function show(string $id)
    {
        return response()->json(Usuario::findOrFail($id), 200);
    }

    //---------------------------------------------------------------------------------------------------




    //---------------------------------------------------------------------------------------------------
    // funcion de actualizar usuarios 

    public function update(UsuarioUpdateRequest $request, string $id)
    {
        try {

            DB::beginTransaction();

            $usuario = Usuario::findOrFail($id);

            $usuario->update([
                'nombres' => $request->nombres,
                'apellidos' => $request->apellidos,
                'correo' => $request->correo,
                'contraseña' => Hash::make($request->contraseña),
                'estado' => $request->estado
            ]);

            DB::commit();

            return response()->json([
                'mensaje' => 'Usuario actualizado correctamente.',
                'status' => true,
                'data' => $usuario
            ], 200);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'mensaje' => 'Ocurrió un error al actualizar el usuario.',
                'status' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
    //---------------------------------------------------------------------------------------------------



    //---------------------------------------------------------------------------------------------------
    // función para desactivar un usuario
    public function destroy(string $id)
    {
        $usuario = Usuario::findOrFail($id);

        $usuario->estado = 0;
        $usuario->save();

        return response()->json([
            'mensaje' => 'Usuario desactivado correctamente',
            'data' => $usuario
        ], 200);
    }
    //---------------------------------------------------------------------------------------------------




    //---------------------------------------------------------------------------------------------------
    //funcion de activar usuario
    public function activar(string $id)
    {
        $usuario = Usuario::findOrFail($id);

        $usuario->estado = 1;
        $usuario->save();

        return response()->json([
            'mensaje' => 'Usuario activado correctamente',
            'data' => $usuario
        ], 200);
    }
    //---------------------------------------------------------------------------------------------------



}
