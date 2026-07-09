<?php
/**
 * Migración: Creación de la tabla lugares
 *
 * Descripción:
 * Crea la tabla `lugares` que almacena la información detallada de todos
 * los puntos de interés turístico (zonas, hoteles, restaurantes).
 *
 * Responsabilidad:
 * - Almacenar datos geoespaciales (lat, lng) para mapas interactivos.
 * - Guardar múltiples fotos en formato JSON.
 * - Vincular cada lugar a su categoría y subcategoría correspondiente.
 *
 * Tablas que crea:
 * - `lugares`
 *
 * Columnas principales:
 * - id, nombre, descripcion, direccion, telefono, horario,
 *   categoria_id (FK → categorias, nullOnDelete),
 *   subcategoria_id (FK → subcategorias, nullOnDelete),
 *   tipo (string), lat (double), lng (double),
 *   rating_promedio (double, default 0),
 *   fotos (json, nullable), activo (boolean, default true), timestamps
 *
 * Rollback:
 * - Elimina la tabla `lugares` con dropIfExists.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lugares', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->string('direccion')->nullable();
            $table->string('telefono')->nullable();
            $table->string('horario')->nullable();
            $table->foreignId('categoria_id')->nullable()->constrained('categorias')->nullOnDelete();
            $table->foreignId('subcategoria_id')->nullable()->constrained('subcategorias')->nullOnDelete();
            $table->string('tipo');
            $table->double('lat');
            $table->double('lng');
            $table->double('rating_promedio')->default(0);
            $table->json('fotos')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lugares');
    }
};
