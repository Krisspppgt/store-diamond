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
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('order_id')->constrained()->cascadeOnDelete();
        $table->string('payment_gateway')->default('midtrans'); // midtrans / xendit, jaga2 kalau ganti provider
        $table->string('gateway_transaction_id')->nullable();   // ID transaksi dari Midtrans/Xendit
        $table->text('qr_string')->nullable();     // raw QR string dari API
        $table->string('qr_image_url')->nullable(); // jika gateway kasih URL image langsung
        $table->unsignedBigInteger('amount');
        $table->enum('payment_status', ['pending', 'settlement', 'expired', 'failed'])->default('pending');
        $table->timestamp('expired_at');           // untuk countdown timer di frontend
        $table->timestamp('paid_at')->nullable();
        $table->json('callback_payload')->nullable(); // simpan RAW response webhook, untuk audit/debug
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
