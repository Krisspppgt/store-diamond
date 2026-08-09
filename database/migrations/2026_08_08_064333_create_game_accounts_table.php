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
    Schema::create('game_accounts', function (Blueprint $table) {
        $table->id();
        $table->foreignId('seller_id')->constrained('users')->cascadeOnDelete();
        $table->string('title');                  // "Akun Mythic Full Skin Epic"
        $table->text('description');
        $table->string('rank');                    // "Mythical Glory", "Legend", dst
        $table->text('game_login_encrypted');       // sama seperti joki_details, WAJIB dienkripsi
        $table->unsignedBigInteger('price');
        $table->enum('status', [
            'pending_review', // baru diajukan, nunggu admin cek
            'listed',         // sudah tayang, siap dibeli
            'sold',           // sudah terjual
            'rejected',       // ditolak admin
        ])->default('pending_review');
        $table->timestamps();

        $table->index('status');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_accounts');
    }
};
