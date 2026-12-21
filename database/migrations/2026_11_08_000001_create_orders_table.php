<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
    Compras de los usuarios. Cada compra tiene uno o más libros
    (ver order_items). El total se guarda en centavos, igual que
    el precio de los libros.
*/
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id('order_id');

            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            $table->string('status', 20)->default('pagada'); // pendiente | pagada | enviada | entregada | rechazada
            $table->unsignedInteger('total');
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
