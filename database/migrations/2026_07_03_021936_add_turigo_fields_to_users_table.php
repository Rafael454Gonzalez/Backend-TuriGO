<?php
/**
 * Migración: Adición de campos TuriGo a la tabla users
 *
 * Descripción:
 * Extiende la tabla `users` por defecto de Laravel con los campos
 * personalizados necesarios para la plataforma TuriGo (nombres, usuario,
 * rol, ubicación geográfica, foto de perfil, etc.).
 *
 * Responsabilidad:
 * - Renombrar 'email' a 'correo'.
 * - Agregar columnas: nombres, usuario, telefono, rol, fecha_registro,
 *   latitud, longitud, ubicacion, foto, activo.
 * - Hacer 'name' nullable (ya no es obligatorio).
 *
 * Tablas que modifica:
 * - `users`
 *
 * Columnas agregadas:
 * - nombres (string), usuario (string, unique), telefono (string),
 *   rol (string, default 'usuario'), fecha_registro (timestamp),
 *   latitud (double), longitud (double), ubicacion (string),
 *   foto (string), activo (boolean, default true)
 *
 * Rollback:
 * - Revierte todos los cambios: restaura 'email', elimina columnas agregadas,
 *   restaura 'name' como no nullable.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->nullable()->change();
            $table->renameColumn('email', 'correo');
            $table->string('nombres')->nullable()->after('id');
            $table->string('usuario')->unique()->nullable()->after('nombres');
            $table->string('telefono')->nullable()->after('correo');
            $table->string('rol')->default('usuario')->after('password');
            $table->timestamp('fecha_registro')->nullable()->after('rol');
            $table->double('latitud')->nullable()->after('fecha_registro');
            $table->double('longitud')->nullable()->after('latitud');
            $table->string('ubicacion')->nullable()->after('longitud');
            $table->string('foto')->nullable()->after('ubicacion');
            $table->boolean('activo')->default(true)->after('foto');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->change();
            $table->renameColumn('correo', 'email');
            $table->dropColumn([
                'nombres', 'usuario', 'telefono', 'rol', 'fecha_registro',
                'latitud', 'longitud', 'ubicacion', 'foto', 'activo',
            ]);
        });
    }
};
