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
        Schema::create('citas_medicamentos', function (Blueprint $table) {
            $table->foreignId('id_Medicamento')->constrained('medicamentos')->cascadeOnDelete();
            $table->foreignId('id_citas')->constrained('citas')->cascadeOnDelete();
            $table->primary(['id_medicamento','id_citas']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citas_medicamentos');
    }
};
