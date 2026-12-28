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
    // 1. Tambah snapshot harga modal & satuan fleksibel di sale_items
    Schema::table('sale_items', function (Blueprint $table) {
        $table->integer('buy_price')->default(0)->after('product_id');
        $table->string('unit')->nullable()->after('qty'); // misal: kg, liter, bks
        $table->decimal('qty', 10, 2)->change(); // biar bisa 0.5 kg, 1.5 liter, dll.
    });

    // 2. Buat tabel incomes (pemasukan)
    Schema::create('incomes', function (Blueprint $table) {
        $table->id();
        $table->foreignId('sale_id')->nullable()->constrained()->nullOnDelete();
        $table->string('title'); // misal: Penjualan TRX-20261228-001
        $table->integer('amount');
        $table->date('income_date');
        $table->text('notes')->nullable();
        $table->timestamps();
    });

    // 3. Tambah sumber dana di tabel expenses
    Schema::table('expenses', function (Blueprint $table) {
        $table->string('funding_source')->default('today_sales')->after('category'); 
        // isi: 'today_sales' atau 'other'
        $table->string('funding_source_note')->nullable()->after('funding_source'); 
        // diisi teks bebas kalau pilih 'other' (misal: "Uang Pribadi")
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
