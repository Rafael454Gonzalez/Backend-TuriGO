<?php
/**
 * Migración: Creación de la tabla favoritos
 *
 * Descripción:
 * Crea la tabla `favoritos` que permite a los usuarios marcar lugares
 * como favoritos para acceder rápidamente a ellos. Implementa una
 * restricción de unicidad para evitar duplicados.
 *
 * Responsabilidad:
 * - Almacenar la relación muchos a muchos entre usuarios y lugares.
 * - Garantizar que un usuario no pueda marcar el mismo lugar más de una vez.
 *
 * Tablas que crea:
 * - `favoritos`
 *
 * Columnas principales:
 * - id, usuario_id (FK → users, cascadeOnDelete),
 *   lugar_id (FK → lugares, cascadeOnDelete), timestamps
 *
 * Restricciones:
 * - Unique compuesto: (usuario_id, lugar_id)
 *
 * Rollback:
 * - Elimina la tabla `favoritos` con dropIfExists.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favoritos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('lugar_id')->constrained('lugares')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['usuario_id', 'lugar_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favoritos');
    }
};
