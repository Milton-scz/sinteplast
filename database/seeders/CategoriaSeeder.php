<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Categoria::create(['nombre' => 'Pintura']);
        Categoria::create(['nombre' => 'Barniz']);
        Categoria::create(['nombre' => 'Impermeabilizante']);
        Categoria::create(['nombre' => 'Recubrimiento']);
        Categoria::create(['nombre' => 'Esmalte']);
        Categoria::create(['nombre' => 'Aditivo']);
        Categoria::create(['nombre' => 'Microcemento']);
    }
}
