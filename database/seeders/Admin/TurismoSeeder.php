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
 * - Insertar lugares de ejemplo con coordenadas reales.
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
            'lat' => -0.9378,
            'lng' => -80.7277,
            'rating_promedio' => 0,
            'activo' => true,
        ]);

        Lugar::create([
            'nombre' => 'Hotel Manta Real',
            'descripcion' => 'Hotel de lujo con vista al mar y piscina infinita.',
            'tipo' => 'hotel',
            'categoria_id' => $hoteles->id,
            'subcategoria_id' => $lujo->id,
            'lat' => -0.9420,
            'lng' => -80.7260,
            'direccion' => 'Av. Malecón 123, Manta',
            'telefono' => '+593 5 262 1234',
            'horario' => '24 horas',
            'rating_promedio' => 0,
            'activo' => true,
        ]);

        Lugar::create([
            'nombre' => 'Hotel Bahía del Pacífico',
            'descripcion' => 'Hotel boutique con vista panorámica al océano.',
            'tipo' => 'hotel',
            'categoria_id' => $hoteles->id,
            'subcategoria_id' => $lujo->id,
            'lat' => -0.9350,
            'lng' => -80.7300,
            'direccion' => 'Av. del Mar 789, Manta',
            'telefono' => '+593 5 262 9012',
            'horario' => '24 horas',
            'rating_promedio' => 0,
            'activo' => true,
        ]);

        Lugar::create([
            'nombre' => 'Hostal El Puerto',
            'descripcion' => 'Hospedaje económico frente al puerto de Manta.',
            'tipo' => 'hotel',
            'categoria_id' => $hoteles->id,
            'subcategoria_id' => $economico->id,
            'lat' => -0.9550,
            'lng' => -80.7180,
            'direccion' => 'Calle Puerto 456, Manta',
            'telefono' => '+593 5 262 5678',
            'horario' => '24 horas',
            'rating_promedio' => 0,
            'activo' => true,
        ]);

        Lugar::create([
            'nombre' => 'Residencial Costa Azul',
            'descripcion' => 'Hospedaje cómodo y accesible cerca de la playa.',
            'tipo' => 'hotel',
            'categoria_id' => $hoteles->id,
            'subcategoria_id' => $economico->id,
            'lat' => -0.9480,
            'lng' => -80.7220,
            'direccion' => 'Costa Azul 321, Manta',
            'telefono' => '+593 5 262 3456',
            'horario' => '24 horas',
            'rating_promedio' => 0,
            'activo' => true,
        ]);

        Lugar::create([
            'nombre' => 'Restaurante El Marino',
            'descripcion' => 'Los mejores mariscos de la región.',
            'tipo' => 'restaurante',
            'categoria_id' => $restaurantes->id,
            'subcategoria_id' => $mariscos->id,
            'lat' => -0.9500,
            'lng' => -80.7120,
            'direccion' => 'Malecón de Manta',
            'telefono' => '+593 5 262 7890',
            'horario' => '12:00 - 22:00',
            'rating_promedio' => 0,
            'activo' => true,
        ]);
    }
}
