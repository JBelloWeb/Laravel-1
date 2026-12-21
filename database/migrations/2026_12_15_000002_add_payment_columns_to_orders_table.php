<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
    Datos de Mercado Pago de cada compra: la preferencia con la que
    se abrió el checkout y el id del pago que devolvió.
*/
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('preference_id')->nullable()->after('paid_at');
            $table->string('payment_id')->nullable()->after('preference_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['preference_id', 'payment_id']);
        });
    }
};
