<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->all();

        // Validasi signature key, supaya tidak sembarang orang bisa palsukan notifikasi
        $signature = hash('sha512',
            $payload['order_id'].
            $payload['status_code'].
            $payload['gross_amount'].
            config('midtrans.server_key')
        );

        if ($signature !== ($payload['signature_key'] ?? null)) {
            Log::warning('Midtrans webhook: invalid signature', $payload);

            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $payment = Payment::whereHas('order', function ($q) use ($payload) {
            $q->where('invoice_number', $payload['order_id']);
        })->first();

        if (! $payment) {
            Log::warning('Midtrans webhook: payment not found', $payload);

            return response()->json(['message' => 'Payment not found'], 404);
        }

        // Simpan raw payload untuk audit
        $payment->update(['callback_payload' => $payload]);

        $transactionStatus = $payload['transaction_status'] ?? null;

        if (in_array($transactionStatus, ['settlement', 'capture'])) {
            $payment->update([
                'payment_status' => 'settlement',
                'paid_at' => now(),
            ]);
            $payment->order->update(['status' => 'paid']);
            $this->completeAccountReservation($payment->order);
        } elseif (in_array($transactionStatus, ['expire'])) {
            $payment->update(['payment_status' => 'expired']);
            $payment->order->update(['status' => 'expired']);
            $this->releaseAccountReservation($payment->order);
        } elseif (in_array($transactionStatus, ['deny', 'cancel', 'failure'])) {
            $payment->update(['payment_status' => 'failed']);
            $payment->order->update(['status' => 'failed']);
            $this->releaseAccountReservation($payment->order);
        }

        return response()->json(['message' => 'OK']);
    }

    private function completeAccountReservation($order): void
    {
        if ($order->order_type === 'account') {
            $order->loadMissing('accountPurchaseDetail');
            $order->accountPurchaseDetail?->gameAccount()->update([
                'status' => 'sold',
                'reserved_until' => null,
            ]);
        }
    }

    private function releaseAccountReservation($order): void
    {
        if ($order->order_type === 'account') {
            $order->loadMissing('accountPurchaseDetail');
            $order->accountPurchaseDetail?->gameAccount()->update(['reserved_until' => null]);
        }
    }
}
