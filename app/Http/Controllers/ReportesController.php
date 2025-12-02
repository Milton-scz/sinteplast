<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use App\Models\Visita;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class ReportesController extends Controller
{

    public function index(Request $request)
    {
        $visitas = Visita::where('page_name', request()->path())->first();
        $tipo = $request->input('tipo');
        $datos = [];

        switch ($tipo) {
            case 'vendedores':
                $datos = User::where('es_vendedor', true)
                    ->withCount('pedidos') // ✅ esto funciona sin select()
                    ->get();

                //dd($datos->toArray());

                break;

            case 'productos':
                $datos = Producto::with(['categoria', 'presentacion', 'tipo_de_producto'])
                    ->get()
                    ->map(function ($producto) {
                        return [
                            'id' => $producto->id,
                            'nombre' => $producto->nombre,
                            'precio' => $producto->precio,
                            'disponible' => $producto->disponible,
                            'categoria' => $producto->categoria?->nombre,
                            'presentacion' => $producto->presentacion?->formato,
                            'tipo' => $producto->tipo_de_producto?->nombre,
                            'cantidad' => $producto->cantidad,
                        ];
                    });
                break;

                // puedes agregar más casos como 'zonas', 'clientes', etc.
        }

        return Inertia::render('Reportes/Index', [
            'datos' => $datos,
            'tipo' => $tipo,
            'visitas' => $visitas
        ]);
    }


    public function exportarPdf(Request $request)
    {
        $tipo = $request->input('tipo');
        $datos = [];

        switch ($tipo) {
            case 'vendedores':
                $datos = User::where('es_vendedor', true)
                    ->withCount('pedidos')
                    ->get();
                break;

            case 'productos':
                $datos = Producto::with(['categoria', 'presentacion', 'tipo_de_producto'])
                    ->get()
                    ->map(function ($producto) {
                        return [
                            'id' => $producto->id,
                            'nombre' => $producto->nombre,
                            'precio' => $producto->precio,
                            'disponible' => $producto->disponible,
                            'categoria' => $producto->categoria?->nombre,
                            'presentacion' => $producto->presentacion?->formato,
                            'tipo' => $producto->tipo_de_producto?->nombre,
                            'cantidad' => $producto->cantidad,
                        ];
                    });
                break;
        }

        $pdf = Pdf::loadView('reportes.pdf', [
            'datos' => $datos,
            'tipo' => $tipo,
        ]);

        return $pdf->download("reporte_{$tipo}.pdf");
    }
}
