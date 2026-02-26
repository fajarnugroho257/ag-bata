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
        Schema::create('bataag_produk_image', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('produk_id');
            $table->string('image_path', 200)->nullable();
            $table->string('image_name', 100)->nullable();
            $table->timestamps();
            //
            $table->foreign('produk_id')->references('id')->on('bataag_produk')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bataag_produk_image', function (Blueprint $table) {
            //
        });
    }
};
