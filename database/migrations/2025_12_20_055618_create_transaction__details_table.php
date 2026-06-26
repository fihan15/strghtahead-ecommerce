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
        Schema::create('transaction__details', function (Blueprint $table) {
            $table->increments('id_transaction_detail');

            $table->integer('id_transaction');
            $table->integer('id_produk');

            $table->string('nama_beli', 255);
            $table->integer('harga_beli');
            $table->integer('jumlah_beli');

            // Rating & Review
            $table->integer('jumlah_rating')->nullable();
            $table->text('ulasan_rating')->nullable();
            $table->dateTime('waktu_rating')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction__details');
    }
};
