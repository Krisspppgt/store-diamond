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
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->string('invoice_number')->unique(); // KS-20250808-XXXXX
        $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // nullable = support guest checkout
        $table->enum('order_type', ['topup', 'joki', 'account']); // tambah 'account'
        $table->unsignedBigInteger('total_price');
        $table->string('whatsapp_number');
        $table->enum('status', [
            'pending',      // menunggu pembayaran
            'paid',         // sudah dibayar, menunggu diproses
            'processing',   // sedang dikerjakan (top-up diproses / joki dikerjakan)
            'completed',    // selesai
            'expired',      // QRIS expired, tidak dibayar
            'cancelled',    // dibatalkan
            'failed',       // gagal (misal saldo top-up provider habis, dll)
        ])->default('pending');
        $table->timestamps();

        $table->index('status'); // sering dipakai untuk filter admin dashboard
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
