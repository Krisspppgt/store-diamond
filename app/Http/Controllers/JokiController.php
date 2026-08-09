<?php

namespace App\Http\Controllers;

use App\Models\JokiPackage;
use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class JokiController extends Controller
{
    public function create()
    {
        $packages = JokiPackage::active()->orderBy('price')->get();
        return view('joki.create', compact('packages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'joki_package_id' => 'required|exists:joki_packages,id',
            'game_login' => 'required|string|max:255',
            'hero_request' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:500',
            'whatsapp_number' => 'required|string|max:20',
        ]);

        $package = JokiPackage::findOrFail($validated['joki_package_id']);

        $order = DB::transaction(function () use ($validated, $package, $request) {
            $order = Order::create([
                'invoice_number' => 'KS-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'user_id' => $request->user()->id,
                'order_type' => 'joki',
                'total_price' => $package->price,
                'whatsapp_number' => $validated['whatsapp_number'],
                'status' => 'pending',
            ]);

            $order->jokiDetail()->create([
                'joki_package_id' => $package->id,
                'game_login_encrypted' => $validated['game_login'],
                'hero_request' => $validated['hero_request'] ?? null,
                'notes' => $validated['notes'] ?? null,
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
