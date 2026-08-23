<?php

namespace App\Http\Controllers;

use App\Models\DiamondProduct;
use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TopupController extends Controller
{
    public function create()
    {
        $products = DiamondProduct::active()->orderBy('price')->get();
        return view('topup.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'diamond_product_id' => 'required|exists:diamond_products,id',
            'game_user_id' => 'required|string|max:50',
            'game_zone_id' => 'required|string|max:20',
            'whatsapp_number' => 'required|string|max:20',
        ]);

        $product = DiamondProduct::findOrFail($validated['diamond_product_id']);

        $order = DB::transaction(function () use ($validated, $product, $request) {
            $order = Order::create([
                'invoice_number' => 'KS-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'user_id' => $request->user()?->id,
                'order_type' => 'topup',
                'total_price' => $product->price,
                'whatsapp_number' => $validated['whatsapp_number'],
                'status' => 'pending',
            ]);

            $order->topupDetail()->create([
                'diamond_product_id' => $product->id,
                'game_user_id' => $validated['game_user_id'],
                'game_zone_id' => $validated['game_zone_id'],
            ]);

            return $order;
        });

        try {
            (new MidtransService())->createQris($order);
        } catch (\Exception $e) {
            $order->update(['status' => 'failed']);
            return back()->withErrors(['payment' => 'Gagal membuat kode pembayaran. Silakan coba lagi.']);
        }

        return redirect()->route('order.show', $order->invoice_number);
    }
}
