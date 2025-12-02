<?php

namespace Database\Seeders;

use App\Models\Presentacion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PresentacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Presentacion::create(['formato' => '1L', 'descripcion' => 'Envase de 1 litro, plástico']);
        Presentacion::create(['formato' => '4L', 'descripcion' => 'Galón de 4 litros, plástico resistente']);
        Presentacion::create(['formato' => '10L', 'descripcion' => 'Balde mediano para uso comercial']);
        Presentacion::create(['formato' => '20L', 'descripcion' => 'Balde grande para aplicaciones industriales']);
        Presentacion::create(['formato' => 'Spray 400ml', 'descripcion' => 'Aerosol ideal para retoques']);
        Presentacion::create(['formato' => '500ml', 'descripcion' => 'Envase pequeño para pruebas o muestras']);
    }
}
