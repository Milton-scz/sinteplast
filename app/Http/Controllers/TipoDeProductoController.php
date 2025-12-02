<?php

namespace App\Http\Controllers;

use App\Models\TipoDeProducto;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TipoDeProductoController extends Controller
{
    public function index()
    {
        $tipodeproductos = TipoDeProducto::all();
        return Inertia::render('TipoDeProductos/Index', [
            'tipodeproductos' => $tipodeproductos
        ]);
    }

    public function create()
    {
        return Inertia::render('TipoDeProductos/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255'
        ]);

        TipoDeProducto::create($request->only('nombre'));

        return redirect()->route('tipodeproductos.index')->with('success', 'Tipo de Producto creada con éxito.');
    }

    public function edit(TipoDeProducto $tipodeproducto)
    {
        return Inertia::render('TipoDeProductos/Edit', [
            'tipodeproducto' => $tipodeproducto
        ]);
    }

    public function update(Request $request, TipoDeProducto $tipodeproducto)
    {
        $request->validate([
            'nombre' => 'required|string|max:255'
        ]);

        $tipodeproducto->update($request->only('nombre'));

        return redirect()->route('tipodeproductos.index')->with('success', 'Tipo de Producto actualizada con éxito.');
    }

    public function destroy(TipoDeProducto $tipodeproducto)
    {
        $tipodeproducto->delete();
        return redirect()->route('tipodeproductos.index')->with('success', 'Tipo de Producto eliminada con éxito.');
    }
}
