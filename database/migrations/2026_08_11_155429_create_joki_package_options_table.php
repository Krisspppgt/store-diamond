<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('joki_package_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('joki_package_id')->constrained()->cascadeOnDelete();
            $table->string('label'); // "1x Match", "Grandmaster ke Immortal"
            $table->unsignedBigInteger('price');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('joki_package_options');
    }
};
