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
        Schema::create('PRODUK', function (Blueprint $table) {
            $table->unsignedBigInteger('id_produk')->primary();
            $table->unsignedBigInteger('id_brand');
            $table->string('nama_produk');
            $table->decimal('harga', 15, 2);
            $table->integer('stok')->default(0);
            $table->string('gambar')->default('default.png');

            $table->foreign('id_brand')
                  ->references('id_brand')
                  ->on('BRAND')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('PRODUK');
    }
};
