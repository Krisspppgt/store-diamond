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
    Schema::create('joki_packages', function (Blueprint $table) {
        $table->id();
        $table->string('name');              // "Epic ke Legend", "Push Rank Mythic"
        $table->string('star_range')->nullable(); // deskripsi tambahan
        $table->unsignedBigInteger('price');
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('joki_packages');
    }
};
