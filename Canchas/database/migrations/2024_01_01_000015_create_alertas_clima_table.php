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
        Schema::create('alertas_clima', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->boolean('activo')->default(true);
            $table->text('texto');
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->index('fecha');
            $table->index('activo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alertas_clima');
    }
};

