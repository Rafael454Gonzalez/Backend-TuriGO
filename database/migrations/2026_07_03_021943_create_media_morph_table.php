<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_morph', function (Blueprint $table) {
            $table->id();
            $table->foreignId('multimedia_id')->constrained('biblioteca_multimedia')->cascadeOnDelete();
            $table->string('model_type', 100);
            $table->unsignedBigInteger('model_id');
            $table->string('role', 50)->comment('icono, portada, miniatura, placeholder, banner, fondo');
            $table->timestamps();
            $table->unique(['multimedia_id', 'model_type', 'model_id', 'role'], 'media_morph_unique');
            $table->index(['model_type', 'model_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_morph');
    }
};
