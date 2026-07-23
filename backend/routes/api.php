<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\MenuController;
use App\Http\Controllers\API\MesaController;
use App\Http\Controllers\API\PedidoController;

Route::post('auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('auth/logout', [AuthController::class, 'logout']);

    Route::get('menu/categorias', [MenuController::class, 'categorias']);
    Route::get('menu/productos', [MenuController::class, 'productos']);

    Route::get('mesas', [MesaController::class, 'index']);
    Route::post('mesas/{mesa}/abrir', [MesaController::class, 'abrir']);

    Route::post('pedidos/{pedido}/items', [PedidoController::class, 'agregarItem']);
    Route::post('pedidos/{pedido}/enviar-ronda', [PedidoController::class, 'enviarRonda']);
});
