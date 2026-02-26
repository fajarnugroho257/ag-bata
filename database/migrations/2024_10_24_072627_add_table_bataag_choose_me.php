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
        Schema::create('bataag_choose_me', function (Blueprint $table) {
            $table->id();
            $table->text('description');
            $table->string('image_path', 200)->nullable();
            $table->string('image_name', 100)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bataag_choose_me', function (Blueprint $table) {
            //
        });
    }
};
