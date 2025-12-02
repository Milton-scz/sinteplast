<?php

namespace Database\Seeders;

use App\Models\Zonas;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ZonasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Zonas::create([
            'nombre' => 'Zona Norte',
            'descripcion' => 'Incluye los distritos del norte de la ciudad',
            'user_id' => 1, 
        ]);

        Zonas::create([
            'nombre' => 'Zona Sur',
            'descripcion' => 'Área residencial y comercial del sur',
            'user_id' => 2,
        ]);

        Zonas::create([
            'nombre' => 'Zona Este',
            'descripcion' => 'Cobertura en barrios periféricos del este',
            'user_id' => 3,
        ]);
    }
}
