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
        Schema::create('bataag_testimoni', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->nullable();
            $table->string('alamat', 250)->nullable();
            $table->text('testimoni')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bataag_testimoni', function (Blueprint $table) {
            //
        });
    }
};
