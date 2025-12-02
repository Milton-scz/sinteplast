<?php

namespace App\Http\Controllers;

use App\Models\Presentacion;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PresentacionController extends Controller
{
    public function index()
    {
        $presentaciones = Presentacion::all();
        return Inertia::render('Presentaciones/Index', [
            'presentaciones' => $presentaciones
        ]);
    }

    public function create()
    {
        return Inertia::render('Presentaciones/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'formato' => 'required|string|max:255',
            'descripcion' => 'required|string|max:255'
        ]);

        Presentacion::create([
            'formato' => $request->formato,
            'descripcion' => $request->descripcion,
        ]);

        return redirect()->route('presentaciones.index')->with('success', 'Presentacion creada con éxito.');
    }

    public function edit(Presentacion $presentacion)
    {
        return Inertia::render('Presentaciones/Edit', [
            'presentacion' => $presentacion
        ]);
    }

    public function update(Request $request, Presentacion $presentacion)
    {
        $request->validate([
            'formato' => 'required|string|max:255',
            'descripcion' => 'required|string|max:255'
        ]);

        $presentacion->update([
            'formato' => $request->formato,
            'descripcion' => $request->descripcion,

        ]);

        return redirect()->route('presentaciones.index')->with('success', 'Presentacion actualizada con éxito.');
    }

    public function destroy(Presentacion $presentacion)
    {
        $presentacion->delete();

        return redirect()->route('presentaciones.index')->with('success', 'Presentacion eliminada con éxito.');
    }
}
