<?php

namespace App\Http\Controllers;

use App\Models\Rutas;
use App\Models\User;
use App\Models\Visita;
use App\Models\Zonas;
use Illuminate\Http\Request;

class RutaController extends Controller
{
    public function index()
    {
        if (auth()->user()->es_administrativo) {
            $rutas = Rutas::all();
        } elseif (auth()->user()->es_supervisor) {
            $zonaId = Zonas::where('user_id', auth()->id())->value('id');
            $rutas = Rutas::where('zona_id', $zonaId)->get();
        }
        $visitas = Visita::where('page_name', request()->path())->first();

        return inertia('Rutas/Index', ['rutas' => $rutas, 'visitas' => $visitas]);
    }

    public function create()
    {

        if (auth()->user()->es_administrativo) {
            $zonas = Zonas::all();
            $vendedores = User::where('es_vendedor', true)->get();
        } elseif (auth()->user()->es_supervisor) {
            $zonaId = Zonas::where('user_id', auth()->id())->value('id');

            $vendedores = User::where('es_vendedor', true)
                ->whereIn('id', function ($query) use ($zonaId) {
                    $query->select('user_id')
                        ->from('rutas')
                        ->where('zona_id', $zonaId);
                })->get();

            $zonas = Zonas::where('id', $zonaId)->get(); // Solo su zona
        }

        return inertia('Rutas/Create', ['zonas' => $zonas, 'vendedores' => $vendedores]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'dias' => 'required|string|max:255',
            'vendedor' => 'required|integer|max:255',
            'zona' => 'required|integer|max:255',
        ]);

        Rutas::create([
            'nombre' => $request->nombre,
            'dias' => $request->dias,
            'user_id' => $request->vendedor,
            'zona_id' => $request->zona
        ]);

        return redirect()->route('rutas.index')->with('success', 'Tamaño creado exitosamente.');
    }

    public function edit(Rutas $ruta)
    {
        $zonas = Zonas::all();
        $vendedores = User::where('es_vendedor', true)->get();
        return inertia('Rutas/Edit', ['ruta' => $ruta, 'vendedores' => $vendedores, 'zonas' => $zonas]);
    }

    public function update(Request $request, Rutas $ruta)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'dias' => 'required|string|max:255',
            'user_id' => 'required|integer|max:255',
            'zona_id' => 'required|integer|max:255',
        ]);

        $ruta->update([
            'nombre' => $request->nombre,
            'dias' => $request->dias,
            'user_id' => $request->user_id,
            'zona_id' => $request->zona_id
        ]);

        return redirect()->route('rutas.index')->with('success', 'Ruta actualizada exitosamente.');
    }

    public function destroy(Rutas $ruta)
    {
        $ruta->delete();

        return redirect()->route('rutas.index')->with('success', 'Tamaño eliminado exitosamente.');
    }
}
