<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Producto;
use App\Models\Tamano;
use App\Models\Visita;
use App\Models\Categoria;
use App\Models\Presentacion;
use App\Models\TipoDeProducto;
use Illuminate\Http\Request;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class ProductoController extends Controller
{
    public function index()
    {
        // Usamos Eager Loading para evitar el problema N+1
        $productos = Producto::with(['tipo_de_producto', 'categoria', 'presentacion'])
            ->where('disponible', true)
            ->orderBy('id')
            ->get()
            ->map(function ($producto) {
                return [
                    'id' => $producto->id,
                    'nombre' => $producto->nombre,
                    'descripcion' => $producto->descripcion,
                    'cantidad' => $producto->cantidad,
                    'precio' => $producto->precio,
                    'catagoria_id' => $producto->categoria_id,
                    'tipo_de_producto' => optional($producto->tipo_de_producto)->nombre,
                    'categoria' => optional($producto->categoria)->nombre,
                    'formato' => optional($producto->presentacion)->formato,
                    'imagen_url' => $producto->imagen_url,
                ];
            });

        $visitas = Visita::where('page_name', request()->path())->first();

        return Inertia::render('Productos/Index', [
            'productos' => $productos,
            'visitas' => $visitas,
            'es_administrativo' => auth()->user()->es_administrativo,
        ]);
    }

    public function create()
    {
        $categorias = Categoria::all();
        $presentaciones = Presentacion::all();
        $tipo_de_producto = TipoDeProducto::all();

        return Inertia::render('Productos/Create', [
            'categorias' => $categorias,
            'presentaciones' => $presentaciones,
            'tipo_de_producto' => $tipo_de_producto
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'cantidad' => 'required|numeric|min:1',
            'presentacion_id' => 'required|integer|exists:presentacions,id',
            'tipo_de_producto_id' => 'required|integer|exists:tipo_de_productos,id',
            'categoria_id' => 'required|integer|exists:categorias,id',
            'descripcion' => 'required|string|max:500',
            'foto' => 'nullable|image|max:2048',
        ]);


        $imagen_url = asset('imagenes/no-disponible.jpg'); // Ruta pública

        if ($request->hasFile('foto')) {
            $imagen_url = cloudinary()->upload($request->file('foto')->getRealPath(), [
                'folder' => 'products',
            ])->getSecurePath();
        }


        Producto::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'categoria_id' => $request->categoria_id,
            'presentacion_id' => $request->presentacion_id,
            'tipo_de_producto_id' => $request->tipo_de_producto_id,
            'imagen_url' => $imagen_url,
            'cantidad' => $request->cantidad
        ]);
        return redirect()->route('productos.index');
    }

    public function show(Producto $producto)
    {
        $visitas = Visita::where('page_name', request()->path())->first();
        $presentacion = Presentacion::find($producto->presentacion_id);
        $categoria = Categoria::find($producto->categoria_id);
        return Inertia::render('Productos/Show', [
            'producto' => $producto,
            'visitas' => $visitas,
            'tamano' => $presentacion,
            'categoria' => $categoria
        ]);
    }

    public function edit(Producto $producto)
    {
        $categorias = Categoria::all();
        $presentaciones = Presentacion::all();
        $tipo_de_producto = TipoDeProducto::all();

        return Inertia::render('Productos/Edit', [
            'producto' => $producto,
            'categorias' => $categorias,
            'presentaciones' => $presentaciones,
            'tipo_de_productos' => $tipo_de_producto
        ]);
    }

    public function update(Request $request, Producto $producto)
    {
        $request->validate([
            'nombre' => 'required',
            'descripcion' => 'required|max:255',
            'precio' => 'required|numeric',
            'categoria_id' => 'required|exists:categorias,id',
            'presentacion_id' => 'required|exists:presentacions,id',
            'tipo_de_producto_id' => 'required|exists:tipo_de_productos,id',
            'cantidad' => 'required|numeric|min:1',
            'foto' => 'nullable|image|max:2048',

        ]);


        $data = [
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'categoria_id' => $request->categoria_id,
            'presentacion_id' => $request->presentacion_id,
            'tipo_de_producto_id' => $request->tipo_de_producto_id,
            'cantidad' => $request->cantidad
        ];

        if ($request->foto) {
            $imagen_url = cloudinary()->upload($request->foto->getRealPath(), [
                'folder' => 'Pizzeria',
            ])->getSecurePath();

            $data['imagen_url'] = $imagen_url;
        }

        $producto->update($data);

        return redirect()->route('productos.index');
    }

    public function destroy(Producto $producto)
    {
        $producto->disponible = false;
        $producto->save();
        return redirect()->route('productos.index');
    }
}
