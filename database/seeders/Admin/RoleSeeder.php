<?php

namespace Database\Seeders\Admin;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create([
            'nombre' => 'Administrador General',
            'slug' => 'administrador_general',
            'permisos' => ['*'],
        ]);

        Role::create([
            'nombre' => 'Editor',
            'slug' => 'editor',
            'permisos' => [
                'biblioteca.*',
                'contenido.*',
                'configuracion.leer',
            ],
        ]);

        Role::create([
            'nombre' => 'Moderador',
            'slug' => 'moderador',
            'permisos' => [
                'biblioteca.leer',
                'contenido.comentarios.*',
                'configuracion.leer',
            ],
        ]);
    }
}
