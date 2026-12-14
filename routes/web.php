<?php

use App\Http\Controllers\ArticuloController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\DevolucionController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\ProveedorController;
use App\Models\Articulo;
use App\Models\Cliente;
use App\Models\Devolucion;
use App\Models\Factura;
use App\Models\Proveedor;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogoController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', function () {
        return view('dashboard', [
            'totalClientes' => Cliente::count(),
            'totalProveedores' => Proveedor::count(),
            'totalArticulos' => Articulo::count(),
            'totalFacturas' => Factura::count(),
            'totalDevoluciones' => Devolucion::count(),
        ]);
    })->name('dashboard');

    // Clientes
    Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');
    Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.store');
    Route::put('/clientes/{cliente}', [ClienteController::class, 'update'])->name('clientes.update');
    Route::delete('/clientes/{cliente}', [ClienteController::class, 'destroy'])->name('clientes.destroy');

    // Proveedores
    Route::get('/proveedores', [ProveedorController::class, 'index'])->name('proveedores.index');
    Route::post('/proveedores', [ProveedorController::class, 'store'])->name('proveedores.store');
    Route::delete('/proveedores/{proveedor}', [ProveedorController::class, 'destroy'])->name('proveedores.destroy');
    Route::put('/proveedores/{proveedor}', [ProveedorController::class, 'update'])->name('proveedores.update');

    // Artículos e Inventario
    Route::get('/articulos', [ArticuloController::class, 'index'])->name('articulos.index');
    Route::post('/articulos', [ArticuloController::class, 'store'])->name('articulos.store');
    Route::post('/articulos/{articulo}/stock', [ArticuloController::class, 'updateStock'])->name('articulos.stock');
    Route::delete('/articulos/{articulo}', [ArticuloController::class, 'destroy'])->name('articulos.destroy');
    Route::put('/articulos/{articulo}', [ArticuloController::class, 'update'])->name('articulos.update');
    
    // Facturación
    Route::get('/facturas', [FacturaController::class, 'index'])->name('facturas.index');
    Route::post('/facturas', [FacturaController::class, 'store'])->name('facturas.store');

    // Devoluciones
    Route::get('/devoluciones', [DevolucionController::class, 'index'])->name('devoluciones.index');
    Route::post('/devoluciones', [DevolucionController::class, 'store'])->name('devoluciones.store');

    // Consultas
    Route::get('/consultas', [FacturaController::class, 'consultas'])->name('consultas.index');
    
    // Catálogos desde la web
    Route::get('/catalogos', [CatalogoController::class, 'index'])->name('catalogos.index');
    Route::post('/catalogos/tipos-documento', [CatalogoController::class, 'storeTipoDocumento'])->name('catalogos.tipo_documento.store');
    Route::post('/catalogos/ciudades', [CatalogoController::class, 'storeCiudad'])->name('catalogos.ciudad.store');
    Route::post('/catalogos/tipos-articulo', [CatalogoController::class, 'storeTipoArticulo'])->name('catalogos.tipo_articulo.store');
    Route::post('/catalogos/formas-pago', [CatalogoController::class, 'storeFormaPago'])->name('catalogos.forma_pago.store');
    Route::put('/catalogos/tipos-documento/{id}', [CatalogoController::class, 'updateTipoDocumento'])->name('catalogos.tipo_documento.update');
    Route::put('/catalogos/ciudades/{id}', [CatalogoController::class, 'updateCiudad'])->name('catalogos.ciudad.update');
    Route::put('/catalogos/tipos-articulo/{id}', [CatalogoController::class, 'updateTipoArticulo'])->name('catalogos.tipo_articulo.update');
    Route::put('/catalogos/formas-pago/{id}', [CatalogoController::class, 'updateFormaPago'])->name('catalogos.forma_pago.update');
});