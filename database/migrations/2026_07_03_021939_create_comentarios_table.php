<?php
/**
 * Migración: Creación de la tabla comentarios
 *
 * Descripción:
 * Crea la tabla `comentarios` que almacena las reseñas y valoraciones
 * que los usuarios realizan sobre los lugares turísticos, con un flujo
 * de moderación de tres estados.
 *
 * Responsabilidad:
 * - Almacenar el texto del comentario y la calificación numérica.
 * - Gestionar el estado de moderación (pendiente/aprobado/rechazado).
 * - Vincular cada comentario a un usuario y a un lugar.
 *
 * Tablas que crea:
 * - `comentarios`
 *
 * Columnas principales:
 * - id, usuario_id (FK → users, cascadeOnDelete),
 *   lugar_id (FK → lugares, cascadeOnDelete),
 *   comentario (text), rating (integer, default 0),
 *   estado (enum: pendiente/aprobado/rechazado, default 'pendiente'),
 *   timestamps
 *
 * Rollback:
 * - Elimina la tabla `comentarios` con dropIfExists.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comentarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('lugar_id')->constrained('lugares')->cascadeOnDelete();
            $table->text('comentario');
            $table->integer('rating')->default(0);
            $table->enum('estado', ['pendiente', 'aprobado', 'rechazado'])->default('pendiente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comentarios');
    }
};
