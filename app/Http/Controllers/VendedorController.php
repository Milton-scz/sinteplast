<?php

namespace App\Http\Controllers;

use App\Models\Rutas;
use App\Models\User;
use App\Models\Visita;
use App\Models\Zonas;
use Illuminate\Http\Request;
use Inertia\Inertia;

class VendedorController extends Controller
{

    public function index()
    {
        if (auth()->user()->es_administrativo) {
            // Administrador: trae todos los vendedores
            $vendedores = User::with('ruta.zona')
                ->where('es_vendedor', true)
                ->get();
        } elseif (auth()->user()->es_supervisor) {
            // Supervisor: trae solo los vendedores de su zona
            $zonaId = Zonas::where('user_id', auth()->id())->value('id');

            $vendedores = User::where('es_vendedor', true)
                ->whereHas('ruta', function ($query) use ($zonaId) {
                    $query->where('zona_id', $zonaId);
                })
                ->with(['ruta' => function ($query) use ($zonaId) {
                    $query->where('zona_id', $zonaId);
                }, 'ruta.zona'])
                ->get();
        } else {
            // Otros roles: no mostrar vendedores
            $vendedores = collect(); // colección vacía
        }

        $visitas = Visita::where('page_name', request()->path())->first();

        return Inertia::render('Vendedores/Index', [
            'users' => $vendedores,
            'visitas' => $visitas
        ]);
    }

    public function create()
    {
        return Inertia::render('Vendedores/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
        ]);

        // Crear el nuevo usuario vendedor
        $nuevoVendedor = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt('password'),
            'es_vendedor' => true,
        ]);
        $nuevoVendedor->assignRole(['vendedor']);

        if (auth()->user()->es_supervisor) {
            $zonaId = Zonas::where('user_id', auth()->id())->value('id');

            if ($zonaId) {
                Rutas::create([
                    'user_id' => $nuevoVendedor->id,
                    'zona_id' => $zonaId,
                    'nombre' => 'Ruta de ' . $nuevoVendedor->name,
                    'dias' => 'Por asignar',
                    'descripcion' => 'Asignada automáticamente',
                ]);
            }
        }

        return redirect()->route('vendedores.index')->with('success', 'Vendedor creado correctamente.');
    }


    public function destroy(User $vendedor)
    {
        $vendedor->delete();
        return redirect()->route('vendedores.index')->with('success', 'Vendedor eliminada con éxito.');
    }
}
