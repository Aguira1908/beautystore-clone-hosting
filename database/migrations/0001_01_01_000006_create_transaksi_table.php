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
        Schema::create('TRANSAKSI', function (Blueprint $table) {
            $table->unsignedBigInteger('id_transaksi')->primary();
            $table->date('tanggal');
            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_customer');
            $table->decimal('total', 15, 2)->default(0);

            $table->foreign('id_user')
                  ->references('id_user')
                  ->on('USER')
                  ->onDelete('cascade');

            $table->foreign('id_customer')
                  ->references('id_customer')
                  ->on('CUSTOMER')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('TRANSAKSI');
    }
};
