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
        Schema::table('products', function (Blueprint $table) {
            // PERINGATAN: Ini akan memotong/membulatkan data desimal yang ada!
            $table->integer('regular_price')->change();
            $table->integer('sale_price')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Mengembalikan ke decimal jika di-rollback
            $table->decimal('regular_price', 8, 2)->change(); 
            $table->decimal('sale_price', 8, 2)->nullable()->change();
        });
    }
};
