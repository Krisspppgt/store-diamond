<?php

namespace App\Http\Controllers;

use App\Models\JokiPackage;
use App\Models\Order;
use App\Models\JokiPackageOption;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class JokiController extends Controller
{
    public function create()
    {
        $packages = JokiPackage::active()
            ->whereHas('options', fn ($q) => $q->active())
            ->with(['options' => fn ($q) => $q->active()->orderBy('sort_order')->orderBy('price')])
            ->get();

        $packagesForJs = $packages->map(function ($package) {
            return [
                'id' => $package->id,
                'name' => $package->name,
                'star_range' => $package->star_range,
                'options' => $package->options->map(function ($option) {
                    return [
                        'id' => $option->id,
                        'group_label' => $option->group_label,
                        'label' => $option->label,
                        'price' => $option->price,
                        'price_formatted' => 'Rp' . number_format($option->price, 0, ',', '.'),
                        'original_price_formatted' => $option->original_price
                            ? 'Rp' . number_format($option->original_price, 0, ',', '.')
                            : null,
                        'discount_label' => $option->discount_label,
                    ];
                })->values(),
            ];
        })->values();

        return view('joki.create', compact('packages', 'packagesForJs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'joki_package_option_id' => 'required|exists:joki_package_options,id',
            'login_via' => 'required|string|in:Moonton Account,Facebook,Google,Temporary Account',
            'user_id_nickname' => 'required|string|max:150',
            'email_phone_moonton_id' => 'required|string|max:150',
            'game_password' => 'required|string|max:255',
            'hero_request' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:500',
            'whatsapp_number' => 'required|string|max:20',
        ]);

        $option = JokiPackageOption::with('package')->findOrFail($validated['joki_package_option_id']);

        $order = DB::transaction(function () use ($validated, $option, $request) {
            $order = Order::create([
                'invoice_number' => 'KS-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'user_id' => $request->user()->id,
                'order_type' => 'joki',
                'total_price' => $option->price,
                'whatsapp_number' => $validated['whatsapp_number'],
                'status' => 'pending',
            ]);

            $order->jokiDetail()->create([
                'joki_package_id' => $option->joki_package_id,
                'joki_package_option_id' => $option->id,
                'game_login_encrypted' => json_encode([
                    'login_via' => $validated['login_via'],
                    'user_id_nickname' => $validated['user_id_nickname'],
                    'email_phone_moonton_id' => $validated['email_phone_moonton_id'],
                    'password' => $validated['game_password'],
                ], JSON_UNESCAPED_UNICODE),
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
