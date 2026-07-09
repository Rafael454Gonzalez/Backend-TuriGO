<?php
/**
 * Migración: Creación de la tabla subcategorias
 *
 * Descripción:
 * Crea la tabla `subcategorias` que almacena las subdivisiones de cada
 * categoría principal, permitiendo una clasificación más detallada
 * de los lugares turísticos.
 *
 * Responsabilidad:
 * - Definir la estructura de subcategorías con clave foránea a categorías.
 * - Establecer la relación jerárquica: categoría → subcategoría → lugar.
 *
 * Tablas que crea:
 * - `subcategorias`
 *
 * Columnas principales:
 * - id (bigIncrements), nombre (string), tipo (string, nullable),
 *   descripcion (text, nullable), icono (string, nullable),
 *   categoria_id (foreignId → categorias, cascadeOnDelete),
 *   activa (boolean, default true), timestamps
 *
 * Rollback:
 * - Elimina la tabla `subcategorias` con dropIfExists.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subcategorias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('tipo')->nullable();
            $table->text('descripcion')->nullable();
            $table->string('icono')->nullable();
            $table->foreignId('categoria_id')->constrained()->cascadeOnDelete();
            $table->boolean('activa')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subcategorias');
    }
};
