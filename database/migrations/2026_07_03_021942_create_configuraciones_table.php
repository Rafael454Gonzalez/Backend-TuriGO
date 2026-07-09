<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuraciones', function (Blueprint $table) {
            $table->id();
            $table->string('grupo', 100)->comment('branding, tema, contacto, redes, general, empty_states, splash, sistema, pantalla_*');
            $table->string('clave', 100);
            $table->enum('tipo', ['recurso', 'texto', 'color', 'numero', 'booleano', 'json']);
            $table->foreignId('recurso_id')->nullable()->constrained('biblioteca_multimedia')->nullOnDelete();
            $table->json('valor')->nullable();
            $table->string('locale', 10)->default('es');
            $table->text('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->unique(['grupo', 'clave', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuraciones');
    }
};
