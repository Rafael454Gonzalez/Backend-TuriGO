<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biblioteca_multimedia', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('nombre');
            $table->string('slug')->unique();
            $table->enum('tipo', ['imagen', 'icono', 'svg', 'emoji', 'sticker', 'video', 'documento', 'audio', 'archivo']);
            $table->string('libreria', 100)->nullable()->comment('MaterialCommunityIcons, FontAwesome, etc.');
            $table->string('valor', 500)->comment('Emoji char / icon key / filename');
            $table->string('archivo', 255)->nullable()->comment('Path en storage');
            $table->string('url', 500)->nullable();
            $table->json('metadata')->nullable()->comment('{width, height, mime, size, duration}');
            $table->string('thumbnail', 255)->nullable()->comment('Thumbnail WebP generado');
            $table->string('alt_text', 255)->nullable();
            $table->boolean('activo')->default(true);
            $table->datetime('activo_desde')->nullable();
            $table->datetime('activo_hasta')->nullable();
            $table->integer('orden')->default(0);
            $table->text('descripcion')->nullable();
            $table->json('tags')->nullable();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biblioteca_multimedia');
    }
};
