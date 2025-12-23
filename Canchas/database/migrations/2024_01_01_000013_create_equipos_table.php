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
        Schema::create('equipos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias')->onDelete('cascade');
            $table->string('nombre');
            $table->string('color1')->nullable();
            $table->string('color2')->nullable();
            $table->string('logo_url')->nullable();
            $table->string('estado')->default('activo');
            $table->foreignId('dt_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index('categoria_id');
            $table->index('dt_user_id');
            $table->index('estado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipos');
    }
};

