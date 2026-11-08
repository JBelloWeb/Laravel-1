<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
    Libros de cada compra. Relación N:N entre orders y books.

    unit_price guarda el precio que tenía el libro al momento de la
    compra: si después cambia el precio del catálogo, la compra vieja
    no se modifica.
*/
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id('order_item_id');

            $table->foreignId('order_id')->constrained('orders', 'order_id')->cascadeOnDelete();
            // restrict: no se puede borrar un libro que ya se vendió.
            $table->foreignId('book_id')->constrained('books', 'book_id')->restrictOnDelete();

            $table->unsignedSmallInteger('quantity');
            $table->unsignedInteger('unit_price');

            $table->timestamps();

            $table->unique(['order_id', 'book_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
