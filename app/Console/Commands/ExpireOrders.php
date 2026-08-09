<?php

namespace App\Console\Commands;

use App\Models\Payment;
use Illuminate\Console\Command;

class ExpireOrders extends Command
{
    protected $signature = 'orders:expire-check';
    protected $description = 'Mengecek dan menandai order yang sudah melewati batas waktu pembayaran sebagai expired';

    public function handle()
    {
        $expiredPayments = Payment::where('payment_status', 'pending')
            ->where('expired_at', '<', now())
            ->get();

        $count = 0;

        foreach ($expiredPayments as $payment) {
            $payment->update(['payment_status' => 'expired']);
            $payment->order->update(['status' => 'expired']);
            $count++;
        }

        $this->info("Berhasil menandai {$count} order sebagai expired.");

        return Command::SUCCESS;
    }
}
