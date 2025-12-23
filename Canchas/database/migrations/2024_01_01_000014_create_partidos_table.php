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
        Schema::create('partidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('torneo_id')->constrained('torneos')->onDelete('cascade');
            $table->foreignId('categoria_id')->constrained('categorias')->onDelete('cascade');
            $table->date('fecha');
            $table->time('hora');
            $table->foreignId('cancha_id')->constrained('canchas')->onDelete('restrict');
            $table->foreignId('local_id')->constrained('equipos')->onDelete('restrict');
            $table->foreignId('visitante_id')->constrained('equipos')->onDelete('restrict');
            $table->integer('goles_local')->nullable();
            $table->integer('goles_visitante')->nullable();
            $table->string('estado')->default('programado');
            $table->text('motivo')->nullable();
            $table->integer('fixture_version')->default(1);
            $table->timestamps();

            $table->index('torneo_id');
            $table->index('categoria_id');
            $table->index('cancha_id');
            $table->index('local_id');
            $table->index('visitante_id');
            $table->index('fecha');
            $table->index(['fecha', 'hora']);
            $table->index('estado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partidos');
    }
};

