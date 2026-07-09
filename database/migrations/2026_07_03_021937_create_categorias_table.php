<?php
/**
 * Migración: Creación de la tabla categorias
 *
 * Descripción:
 * Crea la tabla `categorias` que almacena las categorías principales
 * de lugares turísticos (Zonas Turísticas, Hoteles, Restaurantes).
 *
 * Responsabilidad:
 * - Definir la estructura base del catálogo de categorías.
 * - Ser la tabla padre referenciada por subcategorías y lugares.
 *
 * Tablas que crea:
 * - `categorias`
 *
 * Columnas principales:
 * - id (bigIncrements), nombre (string), tipo (string, nullable),
 *   descripcion (text, nullable), icono (string, nullable),
 *   activa (boolean, default true), timestamps
 *
 * Rollback:
 * - Elimina la tabla `categorias` con dropIfExists.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('tipo')->nullable();
            $table->text('descripcion')->nullable();
            $table->string('icono')->nullable();
            $table->boolean('activa')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categorias');
    }
};
