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
        Schema::create('actualizacion_medicamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_medicamento')->constrained('medicamentos')->cascadeOnDelete();
            $table->datetime('fecha');
            $table->integer('cantidadAgregado');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actualizacion_medicamentos');
    }
};
