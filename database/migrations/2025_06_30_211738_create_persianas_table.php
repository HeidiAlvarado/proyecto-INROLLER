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
        Schema::create('persianas', function (Blueprint $table) {
    $table->id();
    $table->string('nombre');
    $table->enum('tipo', ['Blackout', 'Dúo']);
    $table->text('descripcion');
    $table->integer('precio_m2'); // En moneda entera (sin decimales)
    $table->string('imagen_principal')->nullable();
    $table->json('galeria')->nullable(); // Array de imágenes opcional
    $table->json('colores')->nullable(); // para guardar múltiples colores
    $table->timestamps();
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('persianas');
    }
};
