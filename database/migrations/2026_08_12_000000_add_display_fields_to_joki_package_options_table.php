<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('joki_package_options', function (Blueprint $table) {
            $table->string('group_label')->nullable()->after('joki_package_id');
            $table->unsignedBigInteger('original_price')->nullable()->after('price');
            $table->string('discount_label')->nullable()->after('original_price');
        });
    }

    public function down(): void
    {
        Schema::table('joki_package_options', function (Blueprint $table) {
            $table->dropColumn(['group_label', 'original_price', 'discount_label']);
        });
    }
};
