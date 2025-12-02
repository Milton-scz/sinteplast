<?php

namespace Database\Seeders;

use App\Models\TipoDeProducto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TipoDeProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TipoDeProducto::create(['nombre' => 'Interior']);
        TipoDeProducto::create(['nombre' => 'Exterior']);
        TipoDeProducto::create(['nombre' => 'Multiuso']);
        TipoDeProducto::create(['nombre' => 'Industrial']);
        TipoDeProducto::create(['nombre' => 'Decorativo']);
        TipoDeProducto::create(['nombre' => 'Automotriz']);
        TipoDeProducto::create(['nombre' => 'Base agua']);
        TipoDeProducto::create(['nombre' => 'Base solvente']);
    }
}
