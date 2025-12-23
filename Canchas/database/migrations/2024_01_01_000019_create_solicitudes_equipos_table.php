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
        Schema::create('solicitudes_equipos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('torneo_id')->constrained('torneos')->onDelete('cascade');
            $table->foreignId('categoria_id')->constrained('categorias')->onDelete('cascade');
            $table->string('nombre');
            $table->string('responsable_nombre');
            $table->string('contacto');
            $table->string('color1')->nullable();
            $table->string('color2')->nullable();
            $table->string('logo_url')->nullable();
            $table->text('comentario')->nullable();
            $table->string('estado')->default('pendiente'); // pendiente, aprobada, lista_espera, rechazada
            $table->text('motivo_rechazo')->nullable();
            $table->date('fecha_ingreso')->nullable();
            $table->string('modo_ingreso')->nullable(); // al_finalizar_rueda, invitado_sin_puntos, compite_desde_fecha
            $table->timestamps();

            $table->index('torneo_id');
            $table->index('categoria_id');
            $table->index('estado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicitudes_equipos');
    }
};

