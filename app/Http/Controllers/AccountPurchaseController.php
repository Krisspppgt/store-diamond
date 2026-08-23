<?php

namespace App\Http\Controllers;

use App\Models\GameAccount;
use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AccountPurchaseController extends Controller
{
    public function store(Request $request, GameAccount $gameAccount)
    {
        $validated = $request->validate([
            'whatsapp_number' => 'required|string|max:20',
        ]);

        if ($request->user()->id === $gameAccount->seller_id) {
            throw ValidationException::withMessages([
                'purchase' => 'Anda tidak dapat membeli akun milik sendiri.',
            ]);
        }

        $order = DB::transaction(function () use ($gameAccount, $request, $validated) {
            $account = GameAccount::lockForUpdate()->findOrFail($gameAccount->id);

            if ($account->status !== 'listed' || ($account->reserved_until && $account->reserved_until->isFuture())) {
                throw ValidationException::withMessages([
                    'purchase' => 'Akun ini sedang tidak tersedia. Silakan pilih akun lain.',
                ]);
            }

            $order = Order::create([
                'invoice_number' => 'KS-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
                'user_id' => $request->user()->id,
                'order_type' => 'account',
                'total_price' => $account->price,
                'whatsapp_number' => $validated['whatsapp_number'],
                'status' => 'pending',
            ]);

            $order->accountPurchaseDetail()->create(['game_account_id' => $account->id]);
            $account->update(['reserved_until' => now()->addMinutes(15)]);

            return $order;
        });

        try {
            (new MidtransService)->createQris($order);
        } catch (\Exception $exception) {
            DB::transaction(function () use ($order) {
                $order->accountPurchaseDetail?->gameAccount()->update(['reserved_until' => null]);
                $order->update(['status' => 'failed']);
            });

            return back()->withErrors(['payment' => 'Gagal membuat kode pembayaran. Silakan coba lagi.']);
        }

        return redirect()->route('order.show', $order->invoice_number);
    }
}
