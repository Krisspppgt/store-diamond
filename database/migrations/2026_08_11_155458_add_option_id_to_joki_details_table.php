<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('joki_details', function (Blueprint $table) {
            $table->foreignId('joki_package_option_id')
                ->nullable()
                ->after('joki_package_id')
                ->constrained()
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('joki_details', function (Blueprint $table) {
            $table->dropConstrainedForeignId('joki_package_option_id');
        });
    }
};
