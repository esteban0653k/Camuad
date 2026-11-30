<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\CategoriasController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\DetalleVentaController;
use App\Http\Controllers\MovimientoController;
use App\Http\Controllers\TipoMovimientoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\CompraProveedorController;
use App\Http\Controllers\DetalleCompraController;

Route::prefix('v1')->group(function () {

    // Endpoint de entrada (público)
    Route::post('auth/login', [AuthController::class, 'login']);

    // Rutas protegidas con JWT
    Route::middleware('auth:api')->group(function () {
        Route::prefix('auth')->group(function () {
            Route::get('me', [AuthController::class, 'me']);
            Route::post('logout', [AuthController::class, 'logout']);
            Route::post('refresh', [AuthController::class, 'refresh']);
        });

    // Api Compra Proveedor
    Route::get('compra_proveedor/pendientes', [CompraProveedorController::class, 'listarPendientes']);
    Route::get('compra_proveedor/estado/{estado}', [CompraProveedorController::class, 'listarPorEstado']);
    Route::get('compra_proveedor/proveedor/{nitProveedor}', [CompraProveedorController::class, 'listarPorProveedor']);
    Route::get('compra_proveedor/{id}/detalles', [CompraProveedorController::class, 'obtenerConDetalles']);
    Route::apiResource('compra_proveedor', CompraProveedorController::class);

    // Api Detalle Compra
    Route::get('detalle_compra/compra/{idCompra}', [DetalleCompraController::class, 'listarPorCompra']);
    Route::get('detalle_compra/sku/{sku}', [DetalleCompraController::class, 'listarPorSku']);
    Route::apiResource('detalle_compra', DetalleCompraController::class);

    // Api Proveedores
    Route::get('proveedores/nombre/{name}', [ProveedorController::class, 'findByName']);
    Route::get('proveedores/correo/{correo}', [ProveedorController::class, 'findByCorreo']);
    Route::apiResource('proveedores', ProveedorController::class);

    // Api Clientes
    Route::get('clientes/buscar', [ClienteController::class, 'getNombre']);
    Route::apiResource('clientes', ClienteController::class);

    // Api Marcas
    Route::get('marcas/buscar', [MarcaController::class, 'buscar']);
    Route::apiResource('marcas', MarcaController::class);

    // Api Categorías
    Route::get('categorias/con-productos', [CategoriasController::class, 'conProductos']);
    Route::apiResource('categorias', CategoriasController::class);

    // Api Productos
    Route::get('productos/buscar', [ProductoController::class, 'buscarPorNombre']);
    Route::patch('productos/{sku}/descontar-stock', [ProductoController::class, 'descontarStock']);
    Route::patch('productos/{sku}/reabastecer-stock', [ProductoController::class, 'reabastecerStock']);
    Route::apiResource('productos', ProductoController::class);

    // Api Ventas
    Route::apiResource('ventas', VentaController::class);

    // Api Detalle Venta (solo lectura y cambio de estado)
    Route::apiResource('detalles-venta', DetalleVentaController::class)
        ->only(['index', 'show', 'update']);

    // Api Movimientos (solo lectura: los generan ventas y compras)
    Route::apiResource('movimientos', MovimientoController::class)
        ->only(['index', 'show']);

    // Api Tipos de movimiento
    Route::apiResource('tipos-movimiento', TipoMovimientoController::class)
        ->parameters(['tipos-movimiento' => 'tipo_movimiento']);

    // Api Usuarios
    Route::apiResource('usuarios', UsuarioController::class);

        // Api Roles
        Route::apiResource('roles', RolController::class);
    });
});