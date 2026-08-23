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
<a href="{{ route('order.show', $order->invoice_number) }}"
   class="block bg-brand-bg border border-brand-surfacelight rounded-lg p-4 hover:border-brand-cyan transition">
    <div class="flex justify-between items-start gap-2">
        <div class="min-w-0">
            <p class="font-mono text-xs text-brand-muted truncate">{{ $order->invoice_number }}</p>
            <p class="font-display font-semibold text-brand-text text-sm mt-1">{{ $typeLabel }}</p>
        </div>
        <span class="shrink-0 px-2 py-1 rounded-full text-xs font-medium {{ $statusColor }}">{{ $statusLabel }}</span>
    </div>
    <p class="text-brand-cyan font-display font-semibold text-sm mt-2">
        Rp{{ number_format($order->total_price, 0, ',', '.') }}
    </p>
</a>
