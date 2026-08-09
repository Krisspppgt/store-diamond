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
    Schema::create('game_account_images', function (Blueprint $table) {
        $table->id();
        $table->foreignId('game_account_id')->constrained()->cascadeOnDelete();
        $table->string('image_path'); // path ke storage, screenshot bukti rank/skin
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_account_images');
    }
};
