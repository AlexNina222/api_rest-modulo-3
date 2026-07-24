<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    // funcion de listar todas los clientes
    public function index()
    {
        return response()->json(Cliente::all(), 200);
    }

    // funcion de registrar clientes
    public function store(Request $request)
    {
        $cliente = Cliente::create([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'fecha_registro' => $request->fecha_registro,
            'telefono' => $request->telefono,
            'correo' => $request->correo,
            'direccion' => $request->direccion,
            'carnet' => $request->carnet,
            'estado' => true
        ]);

        return response()->json([
            'mensaje' => 'Cliente registrado correctamente',
            'data' => $cliente
        ], 201);
    }

    // funcion de mostrar cliente por ID
    public function show(string $id)
    {
        return response()->json(Cliente::findOrFail($id), 200);
    }

    // funcion de actualizar cliente 
    public function update(Request $request, string $id)
    {
        $cliente = Cliente::findOrFail($id);

        $cliente->update([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'fecha_registro' => $request->fecha_registro,
            'telefono' => $request->telefono,
            'correo' => $request->correo,
            'direccion' => $request->direccion,
            'carnet' => $request->carnet,
            'estado' => $request->estado
        ]);

        return response()->json([
            'mensaje' => 'Cliente actualizado correctamente',
            'data' => $cliente
        ], 200);
    }

    // funcion de eliminar de cliente
    public function destroy(string $id)
    {
        $cliente = Cliente::findOrFail($id);

        $cliente->delete();

        return response()->json([
            'mensaje' => 'Cliente eliminado correctamente'
        ], 200);
    }
}
