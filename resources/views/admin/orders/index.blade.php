<x-admin-layout>
    <x-slot name="header">Kelola Pesanan</x-slot>

    <div class="bg-brand-surface rounded-xl border border-brand-surfacelight p-5 mb-6">
        <form method="GET" class="flex gap-3">
            <select name="status" class="rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text text-sm">
                <option value="">Semua Status</option>
                @foreach (['pending', 'paid', 'processing', 'completed', 'expired', 'cancelled', 'failed'] as $status)
                    <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>

            <select name="order_type" class="rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text text-sm">
                <option value="">Semua Tipe</option>
                @foreach (['topup', 'joki', 'account'] as $type)
                    <option value="{{ $type }}" {{ request('order_type') === $type ? 'selected' : '' }}>
                        {{ ucfirst($type) }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="bg-brand-cyan text-brand-bg px-4 py-2 rounded-lg text-sm font-medium">
                Filter
            </button>

            @if (request('status') || request('order_type'))
                <a href="{{ route('admin.orders.index') }}" class="text-brand-muted text-sm self-center hover:underline">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <div class="bg-brand-surface rounded-xl border border-brand-surfacelight overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-brand-surfacelight">
                <tr class="text-left text-brand-muted">
                    <th class="px-5 py-3">Invoice</th>
                    <th class="px-5 py-3">Tipe</th>
                    <th class="px-5 py-3">No. WA</th>
                    <th class="px-5 py-3">Total</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3">Tanggal</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr class="border-t border-brand-surfacelight">
                        <td class="px-5 py-3 font-mono text-brand-text">{{ $order->invoice_number }}</td>
                        <td class="px-5 py-3 capitalize text-brand-text">{{ $order->order_type }}</td>
                        <td class="px-5 py-3 text-brand-text">{{ $order->whatsapp_number }}</td>
                        <td class="px-5 py-3 text-brand-text">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td class="px-5 py-3">
                            @php
                                $statusColor = match($order->status) {
                                    'pending' => 'bg-brand-gold/15 text-brand-gold',
                                    'paid', 'processing' => 'bg-brand-cyan/15 text-brand-cyan',
                                    'completed' => 'bg-green-500/15 text-green-400',
                                    default => 'bg-red-500/15 text-red-400',
                                };
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs {{ $statusColor }}">{{ $order->status }}</span>
                        </td>
                        <td class="px-5 py-3 text-brand-muted">{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td class="px-5 py-3">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="text-brand-cyan hover:underline">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-brand-muted">Belum ada pesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
</x-admin-layout>