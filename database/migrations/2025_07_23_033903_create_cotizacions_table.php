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
        Schema::create('cotizaciones', function (Blueprint $table) {
            $table->id();

            // Relación con usuario
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Relación con persiana
            $table->foreignId('persiana_id')->constrained()->onDelete('cascade');

            // Atributos de cotización
            $table->string('color')->nullable();
            $table->decimal('ancho', 5, 2);
            $table->decimal('alto', 5, 2);
            $table->json('accesorios')->nullable();
            $table->decimal('total', 10, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cotizaciones');
    }
};
