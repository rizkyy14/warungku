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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Beras, Minyak, Gula, Gas, Telur, Es Batu
            $table->string('unit')->default('pcs'); // kg, liter, tabung, papan, bks
            $table->integer('buy_price')->default(0); // Harga modal
            $table->integer('sell_price'); // Harga jual
            $table->integer('stock')->default(0);
            $table->integer('min_stock')->default(5); // Batas peringatan stok menipis
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
