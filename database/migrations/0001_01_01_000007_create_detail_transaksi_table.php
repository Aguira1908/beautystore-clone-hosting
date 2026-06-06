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
        Schema::create('DETAIL_TRANSAKSI', function (Blueprint $table) {
            $table->unsignedBigInteger('id_detail')->primary();
            $table->unsignedBigInteger('id_transaksi');
            $table->unsignedBigInteger('id_produk');
            $table->integer('jumlah');
            $table->decimal('subtotal', 15, 2);

            $table->foreign('id_transaksi')
                  ->references('id_transaksi')
                  ->on('TRANSAKSI')
                  ->onDelete('cascade');

            $table->foreign('id_produk')
                  ->references('id_produk')
                  ->on('PRODUK')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('DETAIL_TRANSAKSI');
    }
};
