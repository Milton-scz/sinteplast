<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Cliente;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        //SUPERVISORES
        User::create([
            'name' => 'Brandon Antonio Dávalos Zárate',
            'email' => 'b@gmail.com',
            'password' => bcrypt('password'),
            'es_supervisor' => true,
        ])->assignRole(['supervisor']);

        User::create([
            'name' => 'María Fernanda Vargas',
            'email' => 'maria.vargas@gmail.com',
            'password' => bcrypt('password'),
            'es_supervisor' => true,
        ])->assignRole(['supervisor']);

        User::create([
            'name' => 'Carlos Eduardo Pérez',
            'email' => 'carlos.perez@gmail.com',
            'password' => bcrypt('password'),
            'es_supervisor' => true,
        ])->assignRole(['supervisor']);


        //VENDEDORES

        User::create([
            'name' => 'Luis Alberto Rojas',
            'email' => 'luis.rojas@gmail.com',
            'password' => bcrypt('password'),
            'es_vendedor' => true,
        ])->assignRole(['vendedor']);

        User::create([
            'name' => 'Ana María López',
            'email' => 'ana.lopez@gmail.com',
            'password' => bcrypt('password'),
            'es_vendedor' => true,
        ])->assignRole(['vendedor']);

        User::create([
            'name' => 'Diego Fernández',
            'email' => 'diego.fernandez@gmail.com',
            'password' => bcrypt('password'),
            'es_vendedor' => true,
        ])->assignRole(['vendedor']);


        //ADMINISTRATIVOS
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password'),
            'es_administrativo' => true,
        ])->assignRole(['administrativo']);
    }
}
