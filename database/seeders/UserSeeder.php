<?php

namespace Database\Seeders;

use App\Models\Rol;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRol = Rol::where('nombre', 'Administrador')->first();
        $cajeroRol = Rol::where('nombre', 'Cajero')->first();
        $mozoRol = Rol::where('nombre', 'Mozo')->first();
        $cocinaRol = Rol::where('nombre', 'Cocina')->first();
        $limpiezaRol = Rol::where('nombre', 'Limpieza')->first();

        $usuarios = [
            [
                'name' => 'Carlos Mendoza (Administrador General)',
                'email' => 'admin@eldorado.com',
                'password' => Hash::make('admin123'),
                'rol_id' => $adminRol->id,
            ],
            [
                'name' => 'Rosa Quispe (Cajera Principal)',
                'email' => 'cajero@eldorado.com',
                'password' => Hash::make('cajero123'),
                'rol_id' => $cajeroRol->id,
            ],
            [
                'name' => 'Juan Huamán (Mozo Salón)',
                'email' => 'mozo@eldorado.com',
                'password' => Hash::make('mozo123'),
                'rol_id' => $mozoRol->id,
            ],
            [
                'name' => 'Chef Marcial Condori (Jefe de Cocina)',
                'email' => 'cocina@eldorado.com',
                'password' => Hash::make('cocina123'),
                'rol_id' => $cocinaRol->id,
            ],
            [
                'name' => 'Beatriz Ccallo (Personal de Limpieza y Salón)',
                'email' => 'limpieza@eldorado.com',
                'password' => Hash::make('limpieza123'),
                'rol_id' => $limpiezaRol->id,
            ],
        ];

        foreach ($usuarios as $userData) {
            User::firstOrCreate(['email' => $userData['email']], $userData);
        }
    }
}
