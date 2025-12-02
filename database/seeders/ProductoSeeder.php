<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productos = [
            [
                'nombre' => 'Pintura Látex Interior Blanca',
                'descripcion' => 'Pintura base agua para interiores, acabado mate y fácil aplicación.',
                'precio' => 25.50,
                'imagen_url' => 'https://colorshopbo.vtexassets.com/arquivos/ids/155845-1200-1440?v=638845677506170000&width=1200&height=1440&aspect=true',
                'presentacion_id' => 1,
                'tipo_de_producto_id' => 1,
                'categoria_id' => 1,
                'cantidad' => 100,
                'disponible' => true,
            ],
            [
                'nombre' => 'Barniz para Madera Brillante',
                'descripcion' => 'Barniz sintético de alta resistencia con acabado brillante, ideal para muebles y puertas.',
                'precio' => 40.00,
                'imagen_url' => 'https://colorshopbo.vtexassets.com/arquivos/ids/155844-1200-1440?v=638131296921770000&width=1200&height=1440&aspect=true',
                'presentacion_id' => 2,
                'tipo_de_producto_id' => 2,
                'categoria_id' => 2,
                'cantidad' => 100,
                'disponible' => true,
            ],
            [
                'nombre' => 'Impermeabilizante Acrílico',
                'descripcion' => 'Recubrimiento impermeabilizante para techos, resistente al agua y al sol.',
                'precio' => 75.90,
                'imagen_url' => 'https://colorshopbo.vtexassets.com/arquivos/ids/155859-1200-1440?v=638132265340270000&width=1200&height=1440&aspect=true',
                'presentacion_id' => 3,
                'tipo_de_producto_id' => 3,
                'categoria_id' => 3,
                'cantidad' => 100,
                'disponible' => false,
            ],

            // Productos adicionales con contexto realista
            [
                'nombre' => 'Esmalte Sintético Azul Marino',
                'descripcion' => 'Esmalte sintético de alto brillo para superficies metálicas y madera.',
                'precio' => 32.75,
                'imagen_url' => 'https://colorshopbo.vtexassets.com/arquivos/ids/155824-1200-1440?v=638841297785770000&width=1200&height=1440&aspect=true',
                'presentacion_id' => 1,
                'tipo_de_producto_id' => 2,
                'categoria_id' => 2,
                'cantidad' => 100,
                'disponible' => true,
            ],
            [
                'nombre' => 'Latex Exterior Antihongos',
                'descripcion' => 'Pintura resistente a la intemperie con aditivos antihongos.',
                'precio' => 48.90,
                'imagen_url' => 'https://colorshopbo.vtexassets.com/arquivos/ids/155904-1200-1440?v=638845604942700000&width=1200&height=1440&aspect=true',
                'presentacion_id' => 2,
                'tipo_de_producto_id' => 1,
                'categoria_id' => 1,
                'cantidad' => 100,
                'disponible' => true,
            ],
            [
                'nombre' => 'Sellador Acrílico Universal',
                'descripcion' => 'Sellador de alta penetración para superficies porosas.',
                'precio' => 22.00,
                'imagen_url' => 'https://colorshopbo.vtexassets.com/arquivos/ids/155818-1200-1440?v=638102550913100000&width=1200&height=1440&aspect=true',
                'presentacion_id' => 3,
                'tipo_de_producto_id' => 3,
                'categoria_id' => 3,
                'cantidad' => 100,
                'disponible' => true,
            ],
            [
                'nombre' => 'Fondo Anticorrosivo Rojo Óxido',
                'descripcion' => 'Base protectora para metales contra la oxidación.',
                'precio' => 28.00,
                'imagen_url' => 'https://colorshopbo.vtexassets.com/arquivos/ids/155826-1200-1440?v=638107939975470000&width=1200&height=1440&aspect=true',
                'presentacion_id' => 1,
                'tipo_de_producto_id' => 2,
                'categoria_id' => 2,
                'cantidad' => 100,
                'disponible' => true,
            ],
            [
                'nombre' => 'Pintura Tráfico Amarilla',
                'descripcion' => 'Pintura reflectiva para señalización vial.',
                'precio' => 65.50,
                'imagen_url' => 'https://colorshopbo.vtexassets.com/arquivos/ids/155821-1200-1440?v=638107073632100000&width=1200&height=1440&aspect=true',
                'presentacion_id' => 2,
                'tipo_de_producto_id' => 1,
                'categoria_id' => 1,
                'cantidad' => 100,
                'disponible' => false,
            ],
            [
                'nombre' => 'Impermeabilizante Cementoso',
                'descripcion' => 'Mezcla impermeabilizante para muros y cisternas.',
                'precio' => 55.80,
                'imagen_url' => 'https://colorshopbo.vtexassets.com/arquivos/ids/155859-1200-1440?v=638132265340270000&width=1200&height=1440&aspect=true',
                'presentacion_id' => 3,
                'tipo_de_producto_id' => 3,
                'categoria_id' => 3,
                'cantidad' => 100,
                'disponible' => true,
            ],
            [
                'nombre' => 'Pintura Anticondensación',
                'descripcion' => 'Reduce la condensación y el moho en ambientes húmedos.',
                'precio' => 49.00,
                'imagen_url' => 'https://colorshopbo.vtexassets.com/arquivos/ids/155824-1200-1440?v=638841297785770000&width=1200&height=1440&aspect=true',
                'presentacion_id' => 1,
                'tipo_de_producto_id' => 1,
                'categoria_id' => 1,
                'cantidad' => 100,
                'disponible' => true,
            ],
            [
                'nombre' => 'Esmalte Industrial Gris',
                'descripcion' => 'Ideal para estructuras metálicas en exteriores.',
                'precio' => 60.00,
                'imagen_url' => 'https://colorshopbo.vtexassets.com/arquivos/ids/155866-1200-1440?v=638133657834700000&width=1200&height=1440&aspect=true',
                'presentacion_id' => 2,
                'tipo_de_producto_id' => 2,
                'categoria_id' => 2,
                'cantidad' => 100,
                'disponible' => true,
            ],
            [
                'nombre' => 'Membrana Asfáltica Líquida',
                'descripcion' => 'Impermeabilizante base asfalto para techos planos.',
                'precio' => 80.00,
                'imagen_url' => 'https://colorshopbo.vtexassets.com/arquivos/ids/155863-1200-1440?v=638132275196100000&width=1200&height=1440&aspect=true',
                'presentacion_id' => 3,
                'tipo_de_producto_id' => 3,
                'categoria_id' => 3,
                'cantidad' => 100,
                'disponible' => false,
            ],
            [
                'nombre' => 'Latex Color Durazno',
                'descripcion' => 'Pintura decorativa para interiores.',
                'precio' => 26.50,
                'imagen_url' => 'https://colorshopbo.vtexassets.com/arquivos/ids/155813-1200-1440?v=638102105116970000&width=1200&height=1440&aspect=true',
                'presentacion_id' => 1,
                'tipo_de_producto_id' => 1,
                'categoria_id' => 1,
                'cantidad' => 100,
                'disponible' => true,
            ],
            [
                'nombre' => 'Barniz Marino Transparente',
                'descripcion' => 'Protección extrema contra humedad para madera expuesta.',
                'precio' => 42.30,
                'imagen_url' => 'https://colorshopbo.vtexassets.com/arquivos/ids/155855-1200-1440?v=638132259653500000&width=1200&height=1440&aspect=true',
                'presentacion_id' => 2,
                'tipo_de_producto_id' => 2,
                'categoria_id' => 2,
                'cantidad' => 100,
                'disponible' => true,
            ],
          
        ];

        foreach ($productos as $producto) {
            Producto::create($producto);
        }
    }
}
