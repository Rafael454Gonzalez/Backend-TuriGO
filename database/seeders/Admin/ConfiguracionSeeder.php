<?php

namespace Database\Seeders\Admin;

use App\Models\Configuracion;
use Illuminate\Database\Seeder;

class ConfiguracionSeeder extends Seeder
{
    public function run(): void
    {
        $configs = [
            // Branding
            ['grupo' => 'branding', 'clave' => 'nombre_app', 'tipo' => 'texto', 'valor' => ['value' => 'TuriGo']],
            ['grupo' => 'branding', 'clave' => 'slogan', 'tipo' => 'texto', 'valor' => ['value' => 'Descubre los mejores destinos turísticos']],
            ['grupo' => 'branding', 'clave' => 'version_app', 'tipo' => 'texto', 'valor' => ['value' => '1.0.0']],
            ['grupo' => 'branding', 'clave' => 'icon_marker', 'tipo' => 'texto', 'valor' => ['value' => '🗺️']],
            ['grupo' => 'branding', 'clave' => 'icon_lock', 'tipo' => 'texto', 'valor' => ['value' => '🔒']],
            ['grupo' => 'branding', 'clave' => 'icon_favorites_empty', 'tipo' => 'texto', 'valor' => ['value' => '❤️']],
            ['grupo' => 'branding', 'clave' => 'icon_place_not_found', 'tipo' => 'texto', 'valor' => ['value' => '📍']],
            ['grupo' => 'branding', 'clave' => 'icon_direccion', 'tipo' => 'texto', 'valor' => ['value' => '📍']],
            ['grupo' => 'branding', 'clave' => 'icon_telefono', 'tipo' => 'texto', 'valor' => ['value' => '📞']],
            ['grupo' => 'branding', 'clave' => 'icon_horario', 'tipo' => 'texto', 'valor' => ['value' => '🕐']],
            ['grupo' => 'branding', 'clave' => 'icon_comentarios', 'tipo' => 'texto', 'valor' => ['value' => '💬']],
            ['grupo' => 'branding', 'clave' => 'icon_email', 'tipo' => 'texto', 'valor' => ['value' => '📧']],
            ['grupo' => 'branding', 'clave' => 'icon_phone', 'tipo' => 'texto', 'valor' => ['value' => '📞']],
            ['grupo' => 'branding', 'clave' => 'icon_role', 'tipo' => 'texto', 'valor' => ['value' => '👤']],
            ['grupo' => 'branding', 'clave' => 'icon_calendar', 'tipo' => 'texto', 'valor' => ['value' => '📅']],
            // Branding extras (HomeScreen, PlaceCard, PlaceDetail, AppNavigator, Dashboard)
            ['grupo' => 'branding', 'clave' => 'icon_home', 'tipo' => 'texto', 'valor' => ['value' => '🏠']],
            ['grupo' => 'branding', 'clave' => 'icon_profile', 'tipo' => 'texto', 'valor' => ['value' => '👤']],
            ['grupo' => 'branding', 'clave' => 'icon_hotel', 'tipo' => 'texto', 'valor' => ['value' => '🏨']],
            ['grupo' => 'branding', 'clave' => 'icon_restaurante', 'tipo' => 'texto', 'valor' => ['value' => '🍽️']],
            ['grupo' => 'branding', 'clave' => 'icon_rating', 'tipo' => 'texto', 'valor' => ['value' => '⭐']],
            ['grupo' => 'branding', 'clave' => 'icon_trophy', 'tipo' => 'texto', 'valor' => ['value' => '🏆']],
            ['grupo' => 'branding', 'clave' => 'icon_admin', 'tipo' => 'texto', 'valor' => ['value' => '⚙️']],
            ['grupo' => 'branding', 'clave' => 'icon_logout', 'tipo' => 'texto', 'valor' => ['value' => '🚪']],
            ['grupo' => 'branding', 'clave' => 'icon_fav', 'tipo' => 'texto', 'valor' => ['value' => '❤️']],
            ['grupo' => 'branding', 'clave' => 'icon_fav_active', 'tipo' => 'texto', 'valor' => ['value' => '❤️']],
            ['grupo' => 'branding', 'clave' => 'icon_fav_inactive', 'tipo' => 'texto', 'valor' => ['value' => '🤍']],
            ['grupo' => 'branding', 'clave' => 'icon_users', 'tipo' => 'texto', 'valor' => ['value' => '👥']],
            ['grupo' => 'branding', 'clave' => 'icon_place', 'tipo' => 'texto', 'valor' => ['value' => '📍']],
            ['grupo' => 'branding', 'clave' => 'icon_category', 'tipo' => 'texto', 'valor' => ['value' => '📁']],
            ['grupo' => 'branding', 'clave' => 'icon_subcategory', 'tipo' => 'texto', 'valor' => ['value' => '📂']],
            ['grupo' => 'branding', 'clave' => 'icon_biblioteca', 'tipo' => 'texto', 'valor' => ['value' => '🖼️']],
            ['grupo' => 'branding', 'clave' => 'icon_settings', 'tipo' => 'texto', 'valor' => ['value' => '⚙️']],
            ['grupo' => 'branding', 'clave' => 'icon_theme', 'tipo' => 'texto', 'valor' => ['value' => '🎨']],

            // Tema
            ['grupo' => 'tema', 'clave' => 'color_primario', 'tipo' => 'color', 'valor' => ['value' => '#1976D2']],
            ['grupo' => 'tema', 'clave' => 'color_secundario', 'tipo' => 'color', 'valor' => ['value' => '#FF9800']],
            ['grupo' => 'tema', 'clave' => 'color_header', 'tipo' => 'color', 'valor' => ['value' => '#1976D2']],
            ['grupo' => 'tema', 'clave' => 'color_bottom_tab', 'tipo' => 'color', 'valor' => ['value' => '#1976D2']],
            ['grupo' => 'tema', 'clave' => 'color_admin', 'tipo' => 'color', 'valor' => ['value' => '#9C27B0']],
            ['grupo' => 'tema', 'clave' => 'tema_default', 'tipo' => 'texto', 'valor' => ['value' => 'claro']],

            // Contacto
            ['grupo' => 'contacto', 'clave' => 'email_soporte', 'tipo' => 'texto', 'valor' => ['value' => 'soporte@turigo.com']],
            ['grupo' => 'contacto', 'clave' => 'telefono', 'tipo' => 'texto', 'valor' => ['value' => '+593 99 999 9999']],
            ['grupo' => 'contacto', 'clave' => 'direccion', 'tipo' => 'texto', 'valor' => ['value' => 'Ecuador']],

            // Redes Sociales
            ['grupo' => 'redes', 'clave' => 'facebook', 'tipo' => 'texto', 'valor' => ['value' => 'https://facebook.com/turigo']],
            ['grupo' => 'redes', 'clave' => 'instagram', 'tipo' => 'texto', 'valor' => ['value' => 'https://instagram.com/turigo']],
            ['grupo' => 'redes', 'clave' => 'tiktok', 'tipo' => 'texto', 'valor' => ['value' => '']],
            ['grupo' => 'redes', 'clave' => 'whatsapp', 'tipo' => 'texto', 'valor' => ['value' => '+593999999999']],
            ['grupo' => 'redes', 'clave' => 'sitio_web', 'tipo' => 'texto', 'valor' => ['value' => 'https://turigo.com']],

            // Sistema
            ['grupo' => 'sistema', 'clave' => 'google_maps_api_key', 'tipo' => 'texto', 'valor' => ['value' => '']],
            ['grupo' => 'sistema', 'clave' => 'radio_busqueda_km', 'tipo' => 'numero', 'valor' => ['value' => 50]],
            ['grupo' => 'sistema', 'clave' => 'maximo_favoritos', 'tipo' => 'numero', 'valor' => ['value' => 50]],
            ['grupo' => 'sistema', 'clave' => 'tiempo_cache_segundos', 'tipo' => 'numero', 'valor' => ['value' => 3600]],
            ['grupo' => 'sistema', 'clave' => 'version_minima_app', 'tipo' => 'texto', 'valor' => ['value' => '1.0.0']],
            ['grupo' => 'sistema', 'clave' => 'idioma_default', 'tipo' => 'texto', 'valor' => ['value' => 'es']],

            // Estados Vacíos (español)
            ['grupo' => 'empty_states', 'clave' => 'favoritos_vacio', 'tipo' => 'json', 'valor' => ['value' => ['titulo' => 'Sin favoritos', 'descripcion' => 'No has agregado lugares a favoritos', 'icono' => '❤️', 'boton' => 'Explorar lugares', 'accion' => 'navigate:Explorar']], 'locale' => 'es'],
            ['grupo' => 'empty_states', 'clave' => 'comentarios_vacio', 'tipo' => 'json', 'valor' => ['value' => ['titulo' => 'Sin comentarios', 'descripcion' => 'Sé el primero en comentar', 'icono' => '💬']], 'locale' => 'es'],
            ['grupo' => 'empty_states', 'clave' => 'resultados_vacio', 'tipo' => 'json', 'valor' => ['value' => ['titulo' => 'Sin resultados', 'descripcion' => 'No encontramos lo que buscas', 'icono' => '🔍']], 'locale' => 'es'],
            ['grupo' => 'empty_states', 'clave' => 'error_generico', 'tipo' => 'json', 'valor' => ['value' => ['titulo' => 'Algo salió mal', 'descripcion' => 'Intenta de nuevo más tarde', 'icono' => '⚠️', 'boton' => 'Reintentar', 'accion' => 'refresh']], 'locale' => 'es'],

            // Admin empty states
            ['grupo' => 'empty_states', 'clave' => 'lugares_vacio', 'tipo' => 'json', 'valor' => ['value' => ['titulo' => 'Sin lugares', 'descripcion' => 'No hay lugares registrados', 'icono' => '📍']], 'locale' => 'es'],
            ['grupo' => 'empty_states', 'clave' => 'categorias_vacio', 'tipo' => 'json', 'valor' => ['value' => ['titulo' => 'Sin categorías', 'descripcion' => 'No hay categorías registradas', 'icono' => '📁']], 'locale' => 'es'],
            ['grupo' => 'empty_states', 'clave' => 'subcategorias_vacio', 'tipo' => 'json', 'valor' => ['value' => ['titulo' => 'Sin subcategorías', 'descripcion' => 'No hay subcategorías registradas', 'icono' => '📂']], 'locale' => 'es'],
            ['grupo' => 'empty_states', 'clave' => 'biblioteca_vacio', 'tipo' => 'json', 'valor' => ['value' => ['titulo' => 'Sin recursos', 'descripcion' => 'No hay recursos multimedia', 'icono' => '🖼️']], 'locale' => 'es'],
            ['grupo' => 'empty_states', 'clave' => 'historial_vacio', 'tipo' => 'json', 'valor' => ['value' => ['titulo' => 'Sin historial', 'descripcion' => 'No hay historial de versiones', 'icono' => '📜']], 'locale' => 'es'],
            ['grupo' => 'empty_states', 'clave' => 'comentarios_admin_vacio', 'tipo' => 'json', 'valor' => ['value' => ['titulo' => 'Todo al día', 'descripcion' => 'No hay comentarios pendientes', 'icono' => '✅']], 'locale' => 'es'],
            ['grupo' => 'empty_states', 'clave' => 'personalizacion_vacio', 'tipo' => 'json', 'valor' => ['value' => ['titulo' => 'Sin opciones', 'descripcion' => 'No hay configuraciones disponibles para esta pantalla', 'icono' => '🎨']], 'locale' => 'es'],
            ['grupo' => 'empty_states', 'clave' => 'configuraciones_vacio', 'tipo' => 'json', 'valor' => ['value' => ['titulo' => 'Sin configuraciones', 'descripcion' => 'No hay configuraciones en esta sección', 'icono' => '⚙️']], 'locale' => 'es'],

            // Splash
            ['grupo' => 'splash', 'clave' => 'color_fondo', 'tipo' => 'color', 'valor' => ['value' => '#1976D2']],
            ['grupo' => 'splash', 'clave' => 'duracion_ms', 'tipo' => 'numero', 'valor' => ['value' => 2000]],
        ];

        foreach ($configs as $data) {
            Configuracion::create($data);
        }
    }
}
