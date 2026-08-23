@php
    $statusColor = match($order->status) {
        'pending' => 'bg-brand-gold/15 text-brand-gold',
        'paid', 'processing' => 'bg-brand-cyan/15 text-brand-cyan',
        'completed' => 'bg-green-500/15 text-green-400',
        'expired', 'failed', 'cancelled' => 'bg-red-500/15 text-red-400',
        default => 'bg-brand-surfacelight text-brand-muted',
    };
    $statusLabel = match($order->status) {
        'pending' => 'Menunggu Bayar',
        'paid' => 'Sudah Dibayar',
        'processing' => 'Diproses',
        'completed' => 'Selesai',
        'expired' => 'Kedaluwarsa',
        'cancelled' => 'Dibatalkan',
        'failed' => 'Gagal',
        default => $order->status,
    };
    $typeLabel = match($order->order_type) {
        'topup' => 'Top Up',
        'joki' => 'Jasa Joki',
        'account' => 'Beli Akun',
        default => $order->order_type,
    };
@endphp
<tr class="border-b border-brand-surfacelight last:border-0">
    <td class="py-3 pr-4 font-mono text-brand-text">{{ $order->invoice_number }}</td>
    <td class="py-3 pr-4 text-brand-text">{{ $typeLabel }}</td>
    <td class="py-3 pr-4 text-brand-text">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
    <td class="py-3 pr-4">
        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $statusColor }}">{{ $statusLabel }}</span>
    </td>
    <td class="py-3 text-right">
        <a href="{{ route('order.show', $order->invoice_number) }}" class="text-brand-cyan hover:opacity-80 transition text-sm">
            Detail →
        </a>
    </td>
</tr>
