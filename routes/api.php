<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


/* Route::post('/urlcallback', [CarritoController::class, 'urlCallback']); */
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'La API está funcionando correctamente'
    ]);
});
/* Route::post('/consultartransaccion', [CarritoController::class, 'ConsultarEstado']);
 */

use App\Models\Producto;


Route::get('/productos/buscar', function (Request $request) {
    $q = strtolower($request->query('q'));

    if (!$q || strlen($q) < 2) {
        return response()->json([]);
    }

    return Producto::whereRaw('LOWER(nombre) LIKE ?', ["%{$q}%"])
        ->where('cantidad', '>', 0)
        ->select('id', 'nombre', 'precio', 'cantidad as stock')
        ->limit(10)
        ->get();
});
