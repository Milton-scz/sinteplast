<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Visita;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SupervisorController extends Controller
{

    public function index()
    {
        $supervisores = User::with('zona')->where('es_supervisor', true)->get();

        $visitas = Visita::where('page_name', request()->path())->first();

        return Inertia::render('Supervisores/Index', [
            'users' => $supervisores,
            'visitas' => $visitas
        ]);
    }
    public function create()
    {
        return Inertia::render('Supervisores/Create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
        ]);
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt('password'),
            'es_supervisor' => true,
        ])->assignRole(['supervisor']);
        return redirect()->route('supervisores.index')->with('success', 'Supervisor creado correctamente.');
    }
}
