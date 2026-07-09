<?php
/**
 * Seeder DatabaseSeeder — Poblador principal de la base de datos
 *
 * Descripción:
 * Orquesta la ejecución de todos los seeders de la aplicación TuriGo.
 * Es el punto de entrada único para poblar la base de datos con datos
 * iniciales (php artisan db:seed).
 *
 * Responsabilidad:
 * - Llamar secuencialmente a los seeders específicos del sistema.
 * - Administrar el orden de ejecución para respetar dependencias entre tablas.
 *
 * Seeders ejecutados:
 * - AdminUserSeeder → Crea el usuario administrador por defecto.
 * - TurismoSeeder  → Pobla categorías, subcategorías y lugares de ejemplo.
 */

namespace Database\Seeders;

use Database\Seeders\Admin\AdminUserSeeder;
use Database\Seeders\Admin\AssetSeeder;
use Database\Seeders\Admin\BibliotecaSeeder;
use Database\Seeders\Admin\ConfiguracionSeeder;
use Database\Seeders\Admin\RoleSeeder;
use Database\Seeders\Admin\TurismoSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            AdminUserSeeder::class,
            BibliotecaSeeder::class,
            ConfiguracionSeeder::class,
            AssetSeeder::class,
            TurismoSeeder::class,
        ]);
    }
}
