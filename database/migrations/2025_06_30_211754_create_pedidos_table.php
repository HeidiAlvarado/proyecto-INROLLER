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
        Schema::create('pedidos', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('user_id'); // Cliente (relación con tabla users)
    $table->decimal('total', 10, 2);
    $table->string('estado')->default('pendiente');
    $table->string('metodo_pago')->nullable(); // Stripe, PayPal, MercadoPago
    $table->timestamp('fecha_pedido')->useCurrent();
    $table->timestamps();

    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
