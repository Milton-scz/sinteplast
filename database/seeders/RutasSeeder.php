<?php

namespace Database\Seeders;

use App\Models\Rutas;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RutasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Rutas::create([
            'nombre' => 'Ruta Norte A',
            'dias' => 'Lunes, Miércoles, Viernes',
            'zona_id' => 1,   
            'user_id' => 4,    
        ]);

        Rutas::create([
            'nombre' => 'Ruta Sur B',
            'dias' => 'Martes y Jueves',
            'zona_id' => 2,
            'user_id' => 5,
        ]);

        Rutas::create([
            'nombre' => 'Ruta Este C',
            'dias' => 'Lunes a Viernes',
            'zona_id' => 3,
            'user_id' => 6,
        ]);
    }
}
