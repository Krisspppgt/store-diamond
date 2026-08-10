<x-admin-layout>
    <x-slot name="header">Detail Pesanan — {{ $order->invoice_number }}</x-slot>

    <div class="grid grid-cols-3 gap-6">

        <div class="col-span-2 bg-brand-surface rounded-xl border border-brand-surfacelight p-6 space-y-4">
            <div>
                <p class="text-sm text-brand-muted">Tipe Pesanan</p>
                <p class="font-medium text-brand-text capitalize">{{ $order->order_type }}</p>
            </div>
            <div>
                <p class="text-sm text-brand-muted">No. WhatsApp</p>
                <p class="font-medium text-brand-text">{{ $order->whatsapp_number }}</p>
            </div>
            <div>
                <p class="text-sm text-brand-muted">Total</p>
                <p class="font-medium text-brand-text">Rp{{ number_format($order->total_price, 0, ',', '.') }}</p>
            </div>

            <hr class="border-brand-surfacelight">

            @if ($order->order_type === 'topup' && $order->topupDetail)
                <div>
                    <p class="text-sm text-brand-muted mb-1">Detail Top-Up</p>
                    <p class="text-brand-text">User ID: <span class="font-mono">{{ $order->topupDetail->game_user_id }}</span></p>
                    <p class="text-brand-text">Zone ID: <span class="font-mono">{{ $order->topupDetail->game_zone_id }}</span></p>
                    <p class="text-brand-text">Produk: {{ $order->topupDetail->product->name ?? '-' }}</p>
                </div>
            @elseif ($order->order_type === 'joki' && $order->jokiDetail)
                <div>
                    <p class="text-sm text-brand-muted mb-1">Detail Joki</p>
                    <p class="text-brand-text">Paket: {{ $order->jokiDetail->package->name ?? '-' }}</p>
                    <p class="text-brand-text">Login Game: <span class="font-mono">{{ $order->jokiDetail->game_login_encrypted }}</span></p>
                    <p class="text-brand-text">Request Hero: {{ $order->jokiDetail->hero_request ?? '-' }}</p>
                    <p class="text-brand-text">Catatan: {{ $order->jokiDetail->notes ?? '-' }}</p>
                </div>
            @endif
        </div>

        <div class="bg-brand-surface rounded-xl border border-brand-surfacelight p-6 space-y-4">
            <div>
                <p class="text-sm text-brand-muted mb-1">Status Saat Ini</p>
                <span class="px-3 py-1 rounded-full text-sm bg-brand-surfacelight text-brand-text">{{ $order->status }}</span>
            </div>

            <form method="POST" action="{{ route('admin.orders.updateStatus', $order->id) }}" class="space-y-3">
                @csrf
                @method('PATCH')

                <label class="block text-sm text-brand-muted">Ubah Status</label>
                <select name="status" class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text text-sm">
                    @foreach (['pending', 'paid', 'processing', 'completed', 'expired', 'cancelled', 'failed'] as $status)
                        <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="w-full bg-brand-cyan text-brand-bg py-2 rounded-lg text-sm font-medium">
                    Update Status
                </button>
            </form>

            @if ($order->payment)
                <hr class="border-brand-surfacelight">
                <div>
                    <p class="text-sm text-brand-muted">Status Pembayaran</p>
                    <p class="font-medium text-brand-text">{{ $order->payment->payment_status }}</p>
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>