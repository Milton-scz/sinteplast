<?php

use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Application;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\PresentacionController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\RutaController;
use App\Http\Controllers\SupervisorController;
use App\Http\Controllers\VendedorController;
use App\Http\Controllers\ZonaController;
use App\Http\Controllers\ReportesController;
use App\Http\Controllers\TipoDeProductoController;
use App\Models\Producto;
use Illuminate\Http\Request;


Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/productos/buscar', function (Request $request) {
    $q = strtolower($request->query('q'));

    return Producto::whereRaw('LOWER(nombre) LIKE ?', ["%{$q}%"])
        ->where('cantidad', '>', 0)
        ->select('id', 'nombre', 'precio', 'cantidad as stock')
        ->limit(10)
        ->get();
})->name('productos.buscar');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'visitas'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('productos')->middleware(['auth'])->group(function () {
    Route::get('/', [ProductoController::class, 'index'])->middleware('visitas')->name('productos.index');
    Route::get('/create', [ProductoController::class, 'create'])->name('productos.create');
    Route::post('/', [ProductoController::class, 'store'])->name('productos.store');
    Route::get('/{producto}/edit', [ProductoController::class, 'edit'])->name('productos.edit');
    Route::put('/{producto}', [ProductoController::class, 'update'])->name('productos.update');
    Route::delete('/{producto}', [ProductoController::class, 'destroy'])->name('productos.destroy');
    Route::get('/{producto}', [ProductoController::class, 'show'])->middleware('visitas')->name('productos.show');
});

Route::prefix('zonas')->middleware(['auth'])->group(function () {
    Route::get('/', [ZonaController::class, 'index'])->middleware('visitas')->name('zonas.index');
    Route::get('/create', [ZonaController::class, 'create'])->name('zonas.create');
    Route::post('/', [ZonaController::class, 'store'])->name('zonas.store');
    Route::get('/{zona}/edit', [ZonaController::class, 'edit'])->name('zonas.edit');
    Route::put('/{zona}', [ZonaController::class, 'update'])->name('zonas.update');
    Route::delete('/{zona}', [ZonaController::class, 'destroy'])->name('zonas.destroy');
});

Route::prefix('presentaciones')->middleware(['auth'])->group(function () {
    Route::get('/', [PresentacionController::class, 'index'])->middleware('visitas')->name('presentaciones.index');
    Route::get('/create', [PresentacionController::class, 'create'])->name('presentaciones.create');
    Route::post('/', [PresentacionController::class, 'store'])->name('presentaciones.store');
    Route::get('/{presentacion}/edit', [PresentacionController::class, 'edit'])->name('presentaciones.edit');
    Route::put('/{presentacion}', [PresentacionController::class, 'update'])->name('presentaciones.update');
    Route::delete('/{presentacion}', [PresentacionController::class, 'destroy'])->name('presentaciones.destroy');
});


Route::prefix('tipodeproductos')->middleware(['auth'])->group(function () {
    Route::get('/', [TipoDeProductoController::class, 'index'])->middleware('visitas')->name('tipodeproductos.index');
    Route::get('/create', [TipoDeProductoController::class, 'create'])->name('tipodeproductos.create');
    Route::post('/', [TipoDeProductoController::class, 'store'])->name('tipodeproductos.store');
    Route::get('/{tipodeproducto}/edit', [TipoDeProductoController::class, 'edit'])->name('tipodeproductos.edit');
    Route::put('/{tipodeproducto}', [TipoDeProductoController::class, 'update'])->name('tipodeproductos.update');
    Route::delete('/{tipodeproducto}', [TipoDeProductoController::class, 'destroy'])->name('tipodeproductos.destroy');
});

Route::prefix('rutas')->middleware(['auth'])->group(function () {
    Route::get('/', [RutaController::class, 'index'])->middleware('visitas')->name('rutas.index');
    Route::get('/create', [RutaController::class, 'create'])->name('rutas.create');
    Route::post('/', [RutaController::class, 'store'])->name('rutas.store');
    Route::get('/{ruta}/edit', [RutaController::class, 'edit'])->name('rutas.edit');
    Route::put('/{ruta}', [RutaController::class, 'update'])->name('rutas.update');
    Route::delete('/{ruta}', [RutaController::class, 'destroy'])->name('rutas.destroy');
});

Route::prefix('supervisores')->middleware(['auth'])->group(function () {
    Route::get('/', [SupervisorController::class, 'index'])->middleware('visitas')->name('supervisores.index');
    Route::get('/create', [SupervisorController::class, 'create'])->name('supervisores.create');
    Route::post('/', [SupervisorController::class, 'store'])->name('supervisores.store');
    Route::delete('/{pizza}', [SupervisorController::class, 'destroy'])->name('supervisores.destroy');
});

Route::prefix('vendedores')->middleware(['auth'])->group(function () {
    Route::get('/', [VendedorController::class, 'index'])->middleware('visitas')->name('vendedores.index');
    Route::get('/create', [VendedorController::class, 'create'])->name('vendedores.create');
    Route::post('/', [VendedorController::class, 'store'])->name('vendedores.store');
    Route::delete('/{vendedor}', [VendedorController::class, 'destroy'])->name('vendedores.destroy');
});

Route::prefix('reportes')->middleware(['auth'])->group(function () {
    Route::get('/', [ReportesController::class, 'index'])->middleware('visitas')->name('reportes.index');
    Route::get('/exportar/pdf', [ReportesController::class, 'exportarPdf'])->name('reportes.exportar.pdf');
});

Route::prefix('pedidos')->middleware(['auth'])->group(function () {
    Route::get('/', [PedidoController::class, 'index'])->middleware('visitas')->name('pedidos.index');
    Route::get('/create', [PedidoController::class, 'create'])->name('pedidos.create');
    Route::post('/', [PedidoController::class, 'store'])->name('pedidos.store');
    Route::get('/{ruta}/edit', [PedidoController::class, 'edit'])->name('pedidos.edit');
    Route::put('/{ruta}', [PedidoController::class, 'update'])->name('pedidos.update');
    Route::delete('/{ruta}', [PedidoController::class, 'destroy'])->name('pedidos.destroy');
    Route::get('/{pedido}/comprobante', [PedidoController::class, 'descargarComprobante'])->name('pedidos.comprobante');
});

Route::get('/users', [UserController::class, 'index'])->middleware(['auth', 'visitas'])->name('users.index');
Route::delete('/users/{user}', [UserController::class, 'destroy'])->middleware(['auth'])->name('users.destroy');



Route::get('/search', [SearchController::class, 'search'])->name('search');


Route::resource('categorias', CategoriaController::class);






require __DIR__ . '/auth.php';
