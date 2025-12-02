<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pedido;
use Carbon\Carbon;

class PedidoSeeder extends Seeder
{
    public function run(): void
    {
        $fechas = [
            Carbon::now()->subDays(4),
            Carbon::now()->subDays(3),
            Carbon::now()->subDays(2),
            Carbon::now()->subDay(), // ayer
            Carbon::now(), // hoy
        ];

        $pedidos = [
            [
                'user_id' => 6,
                'total' => 150.50,
                'pedido_estado_id' => 3,
                'pago_estado_id' => 2,
                'pago_metodo_id' => 3,
            ],
            [
                'user_id' => 6,
                'total' => 89.99,
                'pedido_estado_id' => 3,
                'pago_estado_id' => 2,
                'pago_metodo_id' => 1,
            ],
            [
                'user_id' => 5,
                'total' => 200.00,
                'pedido_estado_id' => 3,
                'pago_estado_id' => 2,
                'pago_metodo_id' => 2,
            ],
            [
                'user_id' => 4,
                'total' => 120.25,
                'pedido_estado_id' => 3,
                'pago_estado_id' => 2,
                'pago_metodo_id' => 4,
            ],
            [
                'user_id' => 4,
                'total' => 75.00,
                'pedido_estado_id' => 3,
                'pago_estado_id' => 2,
                'pago_metodo_id' => 2,
            ],
        ];

        foreach ($pedidos as $index => $pedido) {
            $nuevoPedido = Pedido::create($pedido);
            $nuevoPedido->created_at = $fechas[$index];
            $nuevoPedido->save();
        }
    }
}
