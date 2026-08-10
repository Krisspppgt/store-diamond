<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-semibold text-xl text-brand-text tracking-wide">
            Detail Pesanan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto px-4">

            <div class="bg-brand-surface rounded-xl border border-brand-surfacelight p-6 space-y-6">

                <div class="text-center border-b border-brand-surfacelight pb-4">
                    <p class="text-sm text-brand-muted">No. Invoice</p>
                    <p class="font-mono font-semibold text-lg text-brand-text">{{ $order->invoice_number }}</p>
                </div>

                <div class="text-center">
                    @php
                        $statusColor = match($order->status) {
                            'pending' => 'bg-brand-gold/15 text-brand-gold',
                            'paid', 'processing' => 'bg-brand-cyan/15 text-brand-cyan',
                            'completed' => 'bg-green-500/15 text-green-400',
                            'expired', 'failed', 'cancelled' => 'bg-red-500/15 text-red-400',
                            default => 'bg-brand-surfacelight text-brand-muted',
                        };
                    @endphp
                    <span class="inline-block px-4 py-1 rounded-full text-sm font-medium {{ $statusColor }}">
                        {{ strtoupper($order->status) }}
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