<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('joki_packages', function (Blueprint $table) {
            $table->string('image_path')->nullable()->after('star_range');
        });
    }

    public function down(): void
    {
        Schema::table('joki_packages', function (Blueprint $table) {
            $table->dropColumn('image_path');
        });
    }
};
