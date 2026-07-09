<?php
/**
 * Seeder TurismoSeeder — Datos turísticos de demostración
 *
 * Descripción:
 * Pobla la base de datos con datos de ejemplo para las categorías,
 * subcategorías y lugares turísticos del aplicativo TuriGo.
 *
 * Responsabilidad:
 * - Insertar categorías principales (Zonas, Hoteles, Restaurantes).
 * - Insertar subcategorías representativas (Playas, Montañas, etc.).
 * - Insertar lugares de ejemplo con coordenadas y ratings simulados.
 *
 * Tablas que modifica:
 * - `categorias`, `subcategorias`, `lugares`
 *
 * Datos insertados (resumen):
 * - 3 categorías (zonas, hoteles, restaurantes).
 * - 7 subcategorías (playas, montañas, parques, lujo, económico, mariscos, tradicional).
 * - 3 lugares de ejemplo (Playa de Manta, Hotel Manta Real, Restaurante El Marino).
 */

namespace Database\Seeders\Admin;

use App\Models\Categoria;
use App\Models\Lugar;
use App\Models\Subcategoria;
use Illuminate\Database\Seeder;

class TurismoSeeder extends Seeder
{
    public function run(): void
    {
        $zonas = Categoria::create(['nombre' => 'Zonas Turísticas', 'tipo' => 'zona', 'icono' => 'map']);
        $hoteles = Categoria::create(['nombre' => 'Hoteles', 'tipo' => 'hotel', 'icono' => 'bed']);
        $restaurantes = Categoria::create(['nombre' => 'Restaurantes', 'tipo' => 'restaurante', 'icono' => 'utensils']);

        $playas = Subcategoria::create(['nombre' => 'Playas', 'tipo' => 'zona', 'categoria_id' => $zonas->id]);
        $montañas = Subcategoria::create(['nombre' => 'Montañas', 'tipo' => 'zona', 'categoria_id' => $zonas->id]);
        $parques = Subcategoria::create(['nombre' => 'Parques Nacionales', 'tipo' => 'zona', 'categoria_id' => $zonas->id]);

        $lujo = Subcategoria::create(['nombre' => 'Hotel de Lujo', 'tipo' => 'hotel', 'categoria_id' => $hoteles->id]);
        $economico = Subcategoria::create(['nombre' => 'Hotel Económico', 'tipo' => 'hotel', 'categoria_id' => $hoteles->id]);

        $mariscos = Subcategoria::create(['nombre' => 'Mariscos', 'tipo' => 'restaurante', 'categoria_id' => $restaurantes->id]);
        $tradicional = Subcategoria::create(['nombre' => 'Comida Tradicional', 'tipo' => 'restaurante', 'categoria_id' => $restaurantes->id]);

        Lugar::create([
            'nombre' => 'Playa de Manta',
            'descripcion' => 'Hermosa playa ubicada en Manta, ideal para el turismo.',
            'tipo' => 'zona',
            'categoria_id' => $zonas->id,
            'subcategoria_id' => $playas->id,
            'lat' => -0.9677,
            'lng' => -80.7089,
            'rating_promedio' => 4.5,
            'activo' => true,
        ]);

        Lugar::create([
            'nombre' => 'Hotel Manta Real',
            'descripcion' => 'Hotel de lujo con vista al mar.',
            'tipo' => 'hotel',
            'categoria_id' => $hoteles->id,
            'subcategoria_id' => $lujo->id,
            'lat' => -0.9677,
            'lng' => -80.7089,
            'rating_promedio' => 4.8,
            'activo' => true,
        ]);

        Lugar::create([
            'nombre' => 'Restaurante El Marino',
            'descripcion' => 'Los mejores mariscos de la región.',
            'tipo' => 'restaurante',
            'categoria_id' => $restaurantes->id,
            'subcategoria_id' => $mariscos->id,
            'lat' => -0.9677,
            'lng' => -80.7089,
            'rating_promedio' => 4.3,
            'activo' => true,
        ]);
    }
}
