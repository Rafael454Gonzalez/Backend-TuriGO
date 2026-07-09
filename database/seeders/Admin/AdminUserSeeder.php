<?php
/**
 * Seeder AdminUserSeeder — Usuario administrador por defecto
 *
 * Descripción:
 * Crea el usuario administrador inicial de la plataforma TuriGo con
 * credenciales predefinidas para el acceso al panel de administración.
 *
 * Responsabilidad:
 * - Poblar la tabla `users` con un registro de rol 'admin'.
 * - Asegurar que exista al menos un administrador tras ejecutar migraciones.
 *
 * Tablas que modifica:
 * - `users`
 *
 * Datos insertados:
 * - usuario: admin
 * - correo: admin@turigo.com
 * - password: Admin123! (hasheado con Bcrypt)
 * - rol: admin, activo: true
 */

namespace Database\Seeders\Admin;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nombres' => 'Administrador',
            'usuario' => 'admin',
            'correo' => 'admin@turigo.com',
            'password' => Hash::make('Admin123!'),
            'telefono' => '0999999999',
            'rol' => 'admin',
            'fecha_registro' => now(),
            'activo' => true,
        ]);
    }
}
