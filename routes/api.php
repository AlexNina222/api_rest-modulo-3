<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\RolUsuarioController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\RepuestoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\DetalleVentaController;
use App\Http\Controllers\RolController;


// Login (sin token)
Route::post('login', [UsuarioController::class, 'login']);



Route::middleware('auth:sanctum')->group(function () {


    // Usuario autenticado
    Route::get('/user', function (Request $request) {
        return $request->user();
    });



    // Activar usuarios
    Route::put('/usuarios/{id}/activar', [UsuarioController::class, 'activar']);


    // Activar roles
    Route::put('/roles/{id}/activar', [RolController::class, 'activar']);


    // Activar rol_usuario
    Route::put('/rol-usuarios/{id}/activar', [RolUsuarioController::class, 'activar']);


    // Activar repuestos
    Route::put('/repuestos/{id}/activar', [RepuestoController::class, 'activar']);



    // Exportar repuestos
    Route::get('/repuestos/exportar', [RepuestoController::class, 'exportar']);


    // Importar repuestos
    Route::post('/repuestos/importar', [RepuestoController::class, 'importar']);



    // Usuarios
    Route::apiResource('usuarios', UsuarioController::class);



    // Roles
    Route::apiResource('roles', RolController::class);



    // Categorías
    Route::apiResource('categorias', CategoriaController::class);



    // Rol Usuario
    Route::apiResource('rol-usuarios', RolUsuarioController::class);



    // Clientes
    Route::apiResource('clientes', ClienteController::class);



    // Repuestos
    Route::apiResource('repuestos', RepuestoController::class);



    // Ventas
    Route::apiResource('ventas', VentaController::class);



    // Detalle de ventas
    Route::apiResource('detalle-ventas', DetalleVentaController::class);


    Route::patch('/ventas/{id}/activar', [VentaController::class, 'activar']);



});