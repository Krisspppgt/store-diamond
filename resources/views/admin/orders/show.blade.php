<x-admin-layout>
    <x-slot name="header">Detail Pesanan — {{ $order->invoice_number }}</x-slot>

    <div class="grid grid-cols-3 gap-6">

        {{-- Info Umum --}}
        <div class="col-span-2 bg-white rounded-xl shadow-sm p-6 space-y-4">
            <div>
                <p class="text-sm text-gray-500">Tipe Pesanan</p>
                <p class="font-medium capitalize">{{ $order->order_type }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">No. WhatsApp</p>
                <p class="font-medium">{{ $order->whatsapp_number }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total</p>
                <p class="font-medium">Rp{{ number_format($order->total_price, 0, ',', '.') }}</p>
            </div>

            <hr>

            {{-- Detail Spesifik Sesuai Tipe --}}
            @if ($order->order_type === 'topup' && $order->topupDetail)
                <div>
                    <p class="text-sm text-gray-500 mb-1">Detail Top-Up</p>
                    <p>User ID: <span class="font-mono">{{ $order->topupDetail->game_user_id }}</span></p>
                    <p>Zone ID: <span class="font-mono">{{ $order->topupDetail->game_zone_id }}</span></p>
                    <p>Produk: {{ $order->topupDetail->product->name ?? '-' }}</p>
                </div>
            @elseif ($order->order_type === 'joki' && $order->jokiDetail)
                <div>
                    <p class="text-sm text-gray-500 mb-1">Detail Joki</p>
                    <p>Paket: {{ $order->jokiDetail->package->name ?? '-' }}</p>
                    <p>Login Game: <span class="font-mono">{{ $order->jokiDetail->game_login_encrypted }}</span></p>
                    <p>Request Hero: {{ $order->jokiDetail->hero_request ?? '-' }}</p>
                    <p>Catatan: {{ $order->jokiDetail->notes ?? '-' }}</p>
                </div>
            @elseif ($order->order_type === 'account' && $order->accountPurchaseDetail)
                <div>
                    <p class="text-sm text-gray-500 mb-1">Detail Pembelian Akun</p>
                    <p>Akun: {{ $order->accountPurchaseDetail->gameAccount->title ?? '-' }}</p>
                </div>
            @endif
        </div>

        {{-- Panel Aksi --}}
        <div class="bg-white rounded-xl shadow-sm p-6 space-y-4">
            <div>
                <p class="text-sm text-gray-500 mb-1">Status Saat Ini</p>
                <span class="px-3 py-1 rounded-full text-sm bg-gray-100">{{ $order->status }}</span>
            </div>

            <form method="POST" action="{{ route('admin.orders.updateStatus', $order->id) }}" class="space-y-3">
                @csrf
                @method('PATCH')

                <label class="block text-sm text-gray-600">Ubah Status</label>
                <select name="status" class="w-full rounded-lg border-gray-300 text-sm">
                    @foreach (['pending', 'paid', 'processing', 'completed', 'expired', 'cancelled', 'failed'] as $status)
                        <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg text-sm">
                    Update Status
                </button>
            </form>

            @if ($order->payment)
                <hr>
                <div>
                    <p class="text-sm text-gray-500">Status Pembayaran</p>
                    <p class="font-medium">{{ $order->payment->payment_status }}</p>
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
