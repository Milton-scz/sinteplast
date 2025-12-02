<?php

namespace App\Http\Controllers;

use App\Models\User;
use Inertia\Inertia;
use App\Models\Pedido;
use App\Models\Visita;
use Illuminate\Http\Request;
use App\Models\DetallePedido;

class DashboardController extends Controller
{
    public function index()
    {
        $visitas = Visita::where('page_name', request()->path())->first();

        $cantUser = User::count();
        $cantAdmin = User::role('administrativo')->count();
        $cantCajero = User::role('supervisor')->count();
        $cantCliente = User::role('vendedor')->count();


        $pizzaMasVendida = DetallePedido::select('producto_id')
            ->selectRaw('SUM(cantidad) as total_pedidos')
            ->groupBy('producto_id')
            ->orderByDesc('total_pedidos')
            ->with('producto') // Carga la relación de producto
            ->first();


        $pizzaMenosVendida = DetallePedido::select('producto_id')
            ->selectRaw('SUM(cantidad) as total_pedidos')
            ->groupBy('producto_id')
            ->orderBy('total_pedidos')
            ->with('producto') // Carga la relación de producto
            ->first();

        $totalVentas = Pedido::sum('total');



        $pedidosByDay = Pedido::selectRaw('DATE (created_at) as day, COUNT(*) as count')
            ->groupBy('day')
            ->pluck('count', 'day');
        $pedidosPorVendedor = User::where('es_vendedor', true)
            ->withCount('pedidos')
            ->get()
            ->map(function ($user) {
                return [
                    'nombre' => $user->name,
                    'cantidad' => $user->pedidos_count,
                ];
            });

        return Inertia::render('Dashboard', [
            'visitas' => $visitas,
            'cantUser' => $cantUser,
            'cantAdmin' => $cantAdmin,
            'cantCajero' => $cantCajero,
            'cantCliente' => $cantCliente,
            'pizzaMasVendida' => $pizzaMasVendida,
            'pizzaMenosVendida' => $pizzaMenosVendida,
            'totalVentas' => $totalVentas,
            'chartData' => [
                'pedidos' => $pedidosByDay,
                'pedidosPorVendedor' => $pedidosPorVendedor,
            ]
        ]);
    }
}
