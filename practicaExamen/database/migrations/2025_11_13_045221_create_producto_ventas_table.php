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
        Schema::create('producto_ventas', function (Blueprint $table) {
            $table->foreignId('idProducto')->constrained('productos')->cascadeOnDelete();
            $table->foreignId('idVenta')->constrained('ventas')->cascadeOnDelete();
            $table->primary(['idProducto','idVenta']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('producto_ventas');
    }
};
