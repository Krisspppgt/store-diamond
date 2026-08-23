<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-semibold text-xl text-brand-text tracking-wide">
            Detail Pesanan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto px-4">

            @php
                $statusColor = match($order->status) {
                    'pending' => 'bg-brand-gold/15 text-brand-gold',
                    'paid', 'processing' => 'bg-brand-cyan/15 text-brand-cyan',
                    'completed' => 'bg-green-500/15 text-green-400',
                    'expired', 'failed', 'cancelled' => 'bg-red-500/15 text-red-400',
                    default => 'bg-brand-surfacelight text-brand-muted',
                };
                $statusLabel = match($order->status) {
                    'pending' => 'MENUNGGU PEMBAYARAN',
                    'paid' => 'PEMBAYARAN DITERIMA',
                    'processing' => 'SEDANG DIPROSES',
                    'completed' => 'PESANAN SELESAI',
                    'expired' => 'PEMBAYARAN KEDALUWARSA',
                    'failed' => 'PEMBAYARAN GAGAL',
                    'cancelled' => 'PESANAN DIBATALKAN',
                    default => strtoupper($order->status),
                };
                $itemName = match($order->order_type) {
                    'topup' => $order->topupDetail?->product?->name ?? 'Top Up Diamond',
                    'joki' => trim(($order->jokiDetail?->package?->name ?? 'Jasa Joki').' '.($order->jokiDetail?->option?->name ?? '')),
                    'account' => $order->accountPurchaseDetail?->gameAccount?->title ?? 'Pembelian Akun Game',
                    default => 'Pesanan',
                };
            @endphp

            <div class="receipt-card animate-receipt-enter bg-brand-surface rounded-xl border border-brand-surfacelight p-6 pb-9 space-y-5 shadow-2xl shadow-black/20">

                <div class="text-center">
                    @if (in_array($order->status, ['paid', 'processing', 'completed']))
                        <div class="animate-success-pop mx-auto mb-3 grid h-12 w-12 place-items-center rounded-full bg-green-500/15 text-2xl text-green-400">✓</div>
                    @endif
                    <p class="font-display text-2xl font-bold tracking-wide text-brand-text">KRISS STORE</p>
                    <p class="mt-1 text-xs text-brand-muted">Bukti transaksi digital</p>
                </div>

                <div class="text-center border-b border-brand-surfacelight pb-4">
                    <p class="text-sm text-brand-muted">No. Invoice</p>
                    <p class="font-mono font-semibold text-lg text-brand-text">{{ $order->invoice_number }}</p>
                </div>

                <div class="text-center">
                    <span class="inline-block rounded-full px-4 py-1 text-sm font-medium {{ $statusColor }} {{ in_array($order->status, ['pending', 'paid', 'processing']) ? 'animate-status-pulse' : '' }}">
                        {{ $statusLabel }}
                    </span>
                </div>

                @if ($order->status === 'pending' && $order->payment)
                    <div class="text-center space-y-4">
                        @if ($order->payment->qr_image_url)
                            <div class="inline-block p-3 bg-white rounded-lg">
                                <img src="{{ $order->payment->qr_image_url }}"
                                     alt="QRIS Code"
                                     class="mx-auto w-56 h-56">
                            </div>
                        @endif

                        <p class="text-2xl font-display font-bold text-brand-text">
                            Rp{{ number_format($order->total_price, 0, ',', '.') }}
                        </p>

                        <div class="bg-brand-bg rounded-lg py-3">
                            <p class="text-sm text-brand-muted">Bayar sebelum</p>
                            <p id="countdown" class="text-xl font-mono font-bold text-brand-gold">--:--</p>
                        </div>

                        <p class="text-xs text-brand-muted">
                            Scan QRIS di atas menggunakan aplikasi e-wallet atau m-banking apapun.
                            Status akan otomatis terupdate setelah pembayaran berhasil.
                        </p>
                    </div>
                @elseif ($order->status === 'expired')
                    <div class="text-center text-red-400">
                        <p>Waktu pembayaran telah habis. Silakan buat pesanan baru.</p>
                    </div>
                @elseif (in_array($order->status, ['paid', 'processing', 'completed']))
                    <div class="text-center text-green-400">
                        <p>Pembayaran berhasil diterima. Pesanan Anda sedang diproses.</p>
                    </div>
                @endif

                <div class="receipt-divider pt-4 space-y-3 text-sm">
                    <div class="flex items-start justify-between gap-5">
                        <span class="text-brand-muted">Produk</span>
                        <span class="max-w-[65%] text-right font-medium text-brand-text">{{ $itemName }}</span>
                    </div>
                    <div class="flex justify-between gap-5">
                        <span class="text-brand-muted">Metode bayar</span>
                        <span class="font-medium text-brand-text">{{ $order->payment?->payment_gateway === 'midtrans' ? 'QRIS' : strtoupper($order->payment?->payment_gateway ?? '-') }}</span>
                    </div>
                    <div class="flex justify-between gap-5">
                        <span class="text-brand-muted">Waktu pesanan</span>
                        <span class="text-right text-brand-text">{{ $order->created_at->timezone(config('app.timezone'))->translatedFormat('d M Y, H:i') }}</span>
                    </div>
                    @if ($order->payment?->paid_at)
                        <div class="flex justify-between gap-5">
                            <span class="text-brand-muted">Dibayar pada</span>
                            <span class="text-right text-brand-text">{{ $order->payment->paid_at->timezone(config('app.timezone'))->translatedFormat('d M Y, H:i') }}</span>
                        </div>
                    @endif
                    <div class="receipt-divider flex items-center justify-between pt-4 text-base">
                        <span class="font-semibold text-brand-text">Total pembayaran</span>
                        <span class="font-mono font-bold text-brand-gold">Rp{{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>

                <p class="border-t border-brand-surfacelight pt-4 text-center text-xs leading-relaxed text-brand-muted">
                    Simpan nomor invoice ini untuk melacak pesanan Anda. Terima kasih telah berbelanja di Kriss Store.
                </p>

                <div class="text-center">
                    <a href="{{ route('order.show', $order->invoice_number) }}"
                       class="text-sm text-brand-cyan hover:underline">
                        Refresh Status
                    </a>
                </div>

            </div>
        </div>
    </div>

    @if ($order->status === 'pending' && $order->payment)
    <script>
        const expiredAt = new Date("{{ $order->payment->expired_at->toIso8601String() }}").getTime();

        function updateCountdown() {
            const now = new Date().getTime();
            const distance = expiredAt - now;

            if (distance <= 0) {
                document.getElementById('countdown').innerText = "Waktu Habis";
                clearInterval(timer);
                return;
            }

            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById('countdown').innerText =
                String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
        }

        updateCountdown();
        const timer = setInterval(updateCountdown, 1000);
    </script>
    @endif
</x-app-layout>
