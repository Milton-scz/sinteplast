<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DetallePedido;

class DetallePedidoSeeder extends Seeder
{
    public function run(): void
    {
        $detalles = [
            [
                'pedido_id' => 1,
                'producto_id' => 3,
                'cantidad' => 2,
                'subtotal' => 51.00, // Ej: 2 * 25.50
            ],
            [
                'pedido_id' => 1,
                'producto_id' => 7,
                'cantidad' => 1,
                'subtotal' => 30.00,
            ],
            [
                'pedido_id' => 2,
                'producto_id' => 1,
                'cantidad' => 3,
                'subtotal' => 75.00,
            ],
            [
                'pedido_id' => 3,
                'producto_id' => 6,
                'cantidad' => 2,
                'subtotal' => 120.00,
            ],
            [
                'pedido_id' => 4,
                'producto_id' => 2,
                'cantidad' => 1,
                'subtotal' => 40.00,
            ],
            [
                'pedido_id' => 5,
                'producto_id' => 9,
                'cantidad' => 4,
                'subtotal' => 100.00,
            ],
        ];

        foreach ($detalles as $detalle) {
            DetallePedido::create($detalle);
        }
    }
}
