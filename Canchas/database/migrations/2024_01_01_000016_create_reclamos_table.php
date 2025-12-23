<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reclamos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partido_id')->constrained('partidos')->onDelete('cascade');
            $table->foreignId('creado_por_user_id')->constrained('users')->onDelete('restrict');
            $table->string('tipo');
            $table->text('descripcion');
            $table->string('evidencia_url')->nullable();
            $table->string('estado')->default('pendiente');
            $table->timestamps();

            $table->index('partido_id');
            $table->index('creado_por_user_id');
            $table->index('estado');
            $table->index('tipo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reclamos');
    }
};

