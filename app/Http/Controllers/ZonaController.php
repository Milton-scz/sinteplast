<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Visita;
use App\Models\Zonas;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ZonaController extends Controller
{
    public function index()
    {
        $zonas = Zonas::all();
        $visitas = Visita::where('page_name', request()->path())->first();
        return Inertia::render('Zonas/Index', [
            'zonas' => $zonas,
            'visitas' => $visitas,
        ]);
    }

    public function create()
    {
        $supervisores = User::where('es_supervisor', true)->get();

        return Inertia::render('Zonas/Create', ['supervisores' => $supervisores]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|max:255',
            'supervisor' => 'required|integer|max:255',
        ]);

        Zonas::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'user_id' => $request->supervisor,
        ]);

        return redirect()->route('zonas.index')->with('success', 'Zona creada correctamente.');
    }

    public function edit(Zonas $zona)
    {
        $supervisores = User::where('es_supervisor', true)->get();

        return Inertia::render('Zonas/Edit', [
            'zona' => $zona,
            'supervisores' => $supervisores
        ]);
    }

    public function update(Request $request, Zonas $zona)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|max:255',
            'user_id' => 'required|integer|max:255',
        ]);

        $zona->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'user_id' => $request->user_id,
        ]);

        return redirect()->route('zonas.index')->with('success', 'Zona actualizada con éxito.');
    }

    public function destroy(Zonas $zona)
    {
        $zona->delete();

        return redirect()->route('zonas.index')->with('success', 'Zona eliminada con éxito.');
    }
}
