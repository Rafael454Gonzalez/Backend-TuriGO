<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuracion_historial', function (Blueprint $table) {
            $table->id();
            $table->foreignId('configuracion_id')->nullable()->constrained('configuraciones')->nullOnDelete();
            $table->string('grupo', 100);
            $table->string('clave', 100);
            $table->json('valor_anterior')->nullable();
            $table->json('valor_nuevo')->nullable();
            $table->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->integer('version');
            $table->text('descripcion')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuracion_historial');
    }
};
