<x-admin-layout>
    <x-slot name="header">Dashboard</x-slot>

    <div class="grid grid-cols-4 gap-4 mb-8">
        <div class="bg-brand-surface rounded-xl border border-brand-surfacelight p-5">
            <p class="text-sm text-brand-muted">Pending</p>
            <p class="text-3xl font-display font-bold text-brand-gold">{{ $stats['pending'] }}</p>
        </div>
        <div class="bg-brand-surface rounded-xl border border-brand-surfacelight p-5">
            <p class="text-sm text-brand-muted">Sudah Dibayar</p>
            <p class="text-3xl font-display font-bold text-brand-cyan">{{ $stats['paid'] }}</p>
        </div>
        <div class="bg-brand-surface rounded-xl border border-brand-surfacelight p-5">
            <p class="text-sm text-brand-muted">Sedang Diproses</p>
            <p class="text-3xl font-display font-bold text-brand-cyan">{{ $stats['processing'] }}</p>
        </div>
        <div class="bg-brand-surface rounded-xl border border-brand-surfacelight p-5">
            <p class="text-sm text-brand-muted">Selesai Hari Ini</p>
            <p class="text-3xl font-display font-bold text-green-400">{{ $stats['completed_today'] }}</p>
        </div>
    </div>

    <div class="bg-brand-surface rounded-xl border border-brand-surfacelight p-5">
        <h3 class="font-display font-semibold text-brand-text mb-4">Pesanan Terbaru</h3>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-brand-muted border-b border-brand-surfacelight">
                    <th class="pb-2">Invoice</th>
                    <th class="pb-2">Tipe</th>
                    <th class="pb-2">Total</th>
                    <th class="pb-2">Status</th>
                    <th class="pb-2"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($recentOrders as $order)
                    <tr class="border-b border-brand-surfacelight last:border-0">
                        <td class="py-2 font-mono text-brand-text">{{ $order->invoice_number }}</td>
                        <td class="py-2 capitalize text-brand-text">{{ $order->order_type }}</td>
                        <td class="py-2 text-brand-text">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td class="py-2">
                            <span class="px-2 py-1 rounded-full text-xs bg-brand-surfacelight text-brand-muted">{{ $order->status }}</span>
                        </td>
                        <td class="py-2">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="text-brand-cyan hover:underline">Detail</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-admin-layout> 