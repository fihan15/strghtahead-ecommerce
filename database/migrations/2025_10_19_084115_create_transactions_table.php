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
        Schema::create('transactions', function (Blueprint $table) {
            $table->increments('id_transaction');

            $table->string('kode_transaksi', 50);
            $table->integer('id_member_beli');
            $table->integer('id_member_jual');

            $table->dateTime('tanggal_transaksi')->useCurrent();

            $table->integer('belanja_transaksi');
            $table->integer('ongkir_transaksi');
            $table->integer('total_transaksi');
            $table->integer('bayar_transaksi');

            $table->enum('status_transaksi', [
                'Menunggu Pembayaran',
                'Dikemas',
                'Dikirim',
                'Selesai',
                'Batal'
            ])->default('Menunggu Pembayaran');

            // Pengirim
            $table->string('distrik_pengirim', 255);
            $table->string('nama_pengirim', 100);
            $table->string('wa_pengirim', 50);
            $table->text('alamat_pengirim');

            // Penerima
            $table->string('distrik_penerima', 255);
            $table->string('nama_penerima', 100);
            $table->string('wa_penerima', 50);
            $table->text('alamat_penerima');

            // Ekspedisi
            $table->string('nama_ekspedisi', 100);
            $table->string('layanan_ekspedisi', 100);
            $table->string('estimasi_ekspedisi', 50);
            $table->string('berat_ekspedisi', 50);
            $table->string('resi_ekspedisi', 50)->nullable();

            // Kupon
            $table->string('kode_kupon', 50)->nullable();
            $table->integer('diskon_persen');
            $table->integer('diskon_kupon')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
