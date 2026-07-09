<?php

namespace Database\Seeders\Admin;

use App\Models\BibliotecaMultimedia;
use Illuminate\Database\Seeder;

class BibliotecaSeeder extends Seeder
{
    public function run(): void
    {
        $iconos = [
            // Categorías
            ['nombre' => 'Icono Mapa', 'slug' => 'icono-mapa', 'tipo' => 'emoji', 'valor' => '🗺️', 'tags' => ['categoria'], 'orden' => 1],
            ['nombre' => 'Icono Hotel', 'slug' => 'icono-hotel', 'tipo' => 'emoji', 'valor' => '🏨', 'tags' => ['categoria'], 'orden' => 2],
            ['nombre' => 'Icono Restaurante', 'slug' => 'icono-restaurante', 'tipo' => 'emoji', 'valor' => '🍽️', 'tags' => ['categoria'], 'orden' => 3],
            ['nombre' => 'Icono Genérico', 'slug' => 'icono-generico', 'tipo' => 'emoji', 'valor' => '📁', 'tags' => ['categoria', 'default'], 'orden' => 4],

            // Explore markers
            ['nombre' => 'Marker Zona', 'slug' => 'marker-zona', 'tipo' => 'emoji', 'valor' => '🗺️', 'tags' => ['marker', 'zona'], 'orden' => 5],
            ['nombre' => 'Marker Hotel', 'slug' => 'marker-hotel', 'tipo' => 'emoji', 'valor' => '🏨', 'tags' => ['marker', 'hotel'], 'orden' => 6],
            ['nombre' => 'Marker Restaurante', 'slug' => 'marker-restaurante', 'tipo' => 'emoji', 'valor' => '🍽️', 'tags' => ['marker', 'restaurante'], 'orden' => 7],

            // Estados vacíos
            ['nombre' => 'Empty Favoritos', 'slug' => 'empty-favoritos', 'tipo' => 'emoji', 'valor' => '❤️', 'tags' => ['empty_state'], 'orden' => 8],
            ['nombre' => 'Empty Comentarios', 'slug' => 'empty-comentarios', 'tipo' => 'emoji', 'valor' => '💬', 'tags' => ['empty_state'], 'orden' => 9],
            ['nombre' => 'Empty Lugares', 'slug' => 'empty-lugares', 'tipo' => 'emoji', 'valor' => '📍', 'tags' => ['empty_state'], 'orden' => 10],
            ['nombre' => 'Empty Error', 'slug' => 'empty-error', 'tipo' => 'emoji', 'valor' => '⚠️', 'tags' => ['empty_state'], 'orden' => 11],
            ['nombre' => 'Empty Genérico', 'slug' => 'empty-generico', 'tipo' => 'emoji', 'valor' => '📭', 'tags' => ['empty_state', 'default'], 'orden' => 12],

            // Dashboard
            ['nombre' => 'Dashboard Usuarios', 'slug' => 'dashboard-usuarios', 'tipo' => 'emoji', 'valor' => '👥', 'tags' => ['dashboard'], 'orden' => 13],
            ['nombre' => 'Dashboard Lugares', 'slug' => 'dashboard-lugares', 'tipo' => 'emoji', 'valor' => '📍', 'tags' => ['dashboard'], 'orden' => 14],
            ['nombre' => 'Dashboard Categorías', 'slug' => 'dashboard-categorias', 'tipo' => 'emoji', 'valor' => '📁', 'tags' => ['dashboard'], 'orden' => 15],
            ['nombre' => 'Dashboard Subcategorías', 'slug' => 'dashboard-subcategorias', 'tipo' => 'emoji', 'valor' => '📂', 'tags' => ['dashboard'], 'orden' => 16],
            ['nombre' => 'Dashboard Comentarios', 'slug' => 'dashboard-comentarios', 'tipo' => 'emoji', 'valor' => '💬', 'tags' => ['dashboard'], 'orden' => 17],

            // Perfil
            ['nombre' => 'Perfil Correo', 'slug' => 'perfil-correo', 'tipo' => 'emoji', 'valor' => '📧', 'tags' => ['perfil'], 'orden' => 18],
            ['nombre' => 'Perfil Teléfono', 'slug' => 'perfil-telefono', 'tipo' => 'emoji', 'valor' => '📞', 'tags' => ['perfil'], 'orden' => 19],
            ['nombre' => 'Perfil Admin', 'slug' => 'perfil-admin', 'tipo' => 'emoji', 'valor' => '⚙️', 'tags' => ['perfil'], 'orden' => 20],
            ['nombre' => 'Perfil Logout', 'slug' => 'perfil-logout', 'tipo' => 'emoji', 'valor' => '🚪', 'tags' => ['perfil'], 'orden' => 21],

            // Lugares
            ['nombre' => 'Lugar Rating', 'slug' => 'lugar-rating', 'tipo' => 'emoji', 'valor' => '⭐', 'tags' => ['lugar'], 'orden' => 22],
            ['nombre' => 'Lugar Dirección', 'slug' => 'lugar-direccion', 'tipo' => 'emoji', 'valor' => '📍', 'tags' => ['lugar'], 'orden' => 23],
            ['nombre' => 'Lugar Teléfono', 'slug' => 'lugar-telefono', 'tipo' => 'emoji', 'valor' => '📞', 'tags' => ['lugar'], 'orden' => 24],
            ['nombre' => 'Lugar Horario', 'slug' => 'lugar-horario', 'tipo' => 'emoji', 'valor' => '🕐', 'tags' => ['lugar'], 'orden' => 25],
            ['nombre' => 'Lugar Favorito', 'slug' => 'lugar-favorito', 'tipo' => 'emoji', 'valor' => '❤️', 'tags' => ['lugar'], 'orden' => 26],
            ['nombre' => 'Lugar No Favorito', 'slug' => 'lugar-no-favorito', 'tipo' => 'emoji', 'valor' => '🤍', 'tags' => ['lugar'], 'orden' => 27],

            // Auth
            ['nombre' => 'Auth Login', 'slug' => 'auth-login', 'tipo' => 'emoji', 'valor' => '🔒', 'tags' => ['auth'], 'orden' => 28],
            ['nombre' => 'Auth Error', 'slug' => 'auth-error', 'tipo' => 'emoji', 'valor' => '⚠️', 'tags' => ['auth'], 'orden' => 29],
            ['nombre' => 'Auth Ver Oculto', 'slug' => 'auth-ver-oculto', 'tipo' => 'emoji', 'valor' => '🙈', 'tags' => ['auth'], 'orden' => 30],
            ['nombre' => 'Auth Ver Visible', 'slug' => 'auth-ver-visible', 'tipo' => 'emoji', 'valor' => '👁️', 'tags' => ['auth'], 'orden' => 31],
            ['nombre' => 'Auth Ubicación', 'slug' => 'auth-ubicacion', 'tipo' => 'emoji', 'valor' => '📍', 'tags' => ['auth'], 'orden' => 32],

            // Navegación
            ['nombre' => 'Tab Inicio', 'slug' => 'tab-inicio', 'tipo' => 'emoji', 'valor' => '🏠', 'tags' => ['nav'], 'orden' => 33],
            ['nombre' => 'Tab Explorar', 'slug' => 'tab-explorar', 'tipo' => 'emoji', 'valor' => '🗺️', 'tags' => ['nav'], 'orden' => 34],
            ['nombre' => 'Tab Favoritos', 'slug' => 'tab-favoritos', 'tipo' => 'emoji', 'valor' => '❤️', 'tags' => ['nav'], 'orden' => 35],
            ['nombre' => 'Tab Perfil', 'slug' => 'tab-perfil', 'tipo' => 'emoji', 'valor' => '👤', 'tags' => ['nav'], 'orden' => 36],
        ];

        foreach ($iconos as $data) {
            BibliotecaMultimedia::create($data);
        }
    }
}
