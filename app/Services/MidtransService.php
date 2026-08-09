<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Midtrans\Config;
use Midtrans\CoreApi;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    public function __construct()
    {
        // Konfigurasi SDK Midtrans, dijalankan setiap Service ini dipakai
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = true;   // otomatis bersihkan input dari karakter aneh
        Config::$is3ds = false;         // tidak relevan untuk QRIS
    }

    public function createQris(Order $order): Payment
    {
    $expiredMinutes = 15;

    $params = [
        'payment_type' => 'qris',
        'transaction_details' => [
            'order_id' => $order->invoice_number,
            'gross_amount' => $order->total_price,
        ],
        'qris' => [
            'acquirer' => 'gopay',
        ],
    ];

    try {
        $response = CoreApi::charge($params);
    } catch (\Exception $e) {
        Log::error('Midtrans QRIS generation failed', [
            'order_id' => $order->id,
            'error' => $e->getMessage(),
        ]);
        throw $e;
    }

    // Cari action untuk generate QR code, lalu ambil property 'url'-nya
    $qrAction = collect($response->actions ?? [])
        ->firstWhere('name', 'generate-qr-code');

    $qrImageUrl = $qrAction->url ?? null;

    return Payment::create([
        'order_id' => $order->id,
        'payment_gateway' => 'midtrans',
        'gateway_transaction_id' => $response->transaction_id,
        'qr_string' => $response->qr_string ?? null,
        'qr_image_url' => $qrImageUrl,
        'amount' => $order->total_price,
        'payment_status' => 'pending',
        'expired_at' => now()->addMinutes($expiredMinutes),
        'callback_payload' => (array) $response,
    ]);

    }
}
