<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Halaman detail order + tampilan QRIS
    public function show(string $invoice_number)
    {
        $order = Order::with([
            'payment',
            'topupDetail.product',
            'jokiDetail.package',
            'jokiDetail.option',
            'accountPurchaseDetail.gameAccount',
        ])
            ->where('invoice_number', $invoice_number)
            ->firstOrFail();

        return view('orders.show', compact('order'));
    }

    // Form input nomor invoice untuk tracking
    public function trackingForm()
    {
        return view('orders.tracking-form');
    }

    // Proses submit form tracking -> redirect ke halaman show
    public function track(Request $request)
    {
        $request->validate([
            'invoice_number' => 'required|string',
        ]);

        $order = Order::where('invoice_number', $request->invoice_number)->first();

        if (! $order) {
            return back()->withErrors(['invoice_number' => 'Nomor invoice tidak ditemukan.']);
        }

        return redirect()->route('order.show', $order->invoice_number);
    }
}
