<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bataag_produk', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kategori_id');
            $table->string('produk_name', 200);
            $table->integer('produk_rating');
            $table->string('produk_harga', 50);
            $table->string('produk_ukuran', 50);
            $table->text('produk_deskripsi');
            $table->timestamps();
            //
            $table->foreign('kategori_id')->references('id')->on('bataag_kategori');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bataag_produk', function (Blueprint $table) {
            //
        });
    }
};
