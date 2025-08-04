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
       Schema::create('pedido_producto', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('pedido_id');
    $table->unsignedBigInteger('persiana_id');
    $table->decimal('ancho', 5, 2);
    $table->decimal('alto', 5, 2);
    $table->json('accesorios')->nullable();
    $table->decimal('subtotal', 10, 2);
    $table->timestamps();

    $table->foreign('pedido_id')->references('id')->on('pedidos')->onDelete('cascade');
    $table->foreign('persiana_id')->references('id')->on('persianas')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedido_productos');
    }
};
