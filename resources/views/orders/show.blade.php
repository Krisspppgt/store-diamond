<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Pesanan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto px-4">

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">

                {{-- Info Invoice --}}
                <div class="text-center border-b border-gray-100 pb-4">
                    <p class="text-sm text-gray-500">No. Invoice</p>
                    <p class="font-mono font-semibold text-lg text-gray-800">{{ $order->invoice_number }}</p>
                </div>

                {{-- Status Order --}}
                <div class="text-center">
                    @php
                        $statusColor = match($order->status) {
                            'pending' => 'bg-yellow-100 text-yellow-700',
                            'paid', 'processing' => 'bg-blue-100 text-blue-700',
                            'completed' => 'bg-green-100 text-green-700',
                            'expired', 'failed', 'cancelled' => 'bg-red-100 text-red-700',
                            default => 'bg-gray-100 text-gray-700',
                        };
                    @endphp
                    <span class="inline-block px-4 py-1 rounded-full text-sm font-medium {{ $statusColor }}">
                        {{ strtoupper($order->status) }}
                    </span>
                </div>

                {{-- Tampilkan QRIS HANYA jika status masih pending & payment ada --}}
                @if ($order->status === 'pending' && $order->payment)
                    <div class="text-center space-y-4">
                        @if ($order->payment->qr_image_url)
                            <img src="{{ $order->payment->qr_image_url }}"
                                 alt="QRIS Code"
                                 class="mx-auto w-64 h-64 border border-gray-200 rounded-lg">
                        @endif

                        <p class="text-2xl font-bold text-gray-800">
                            Rp{{ number_format($order->total_price, 0, ',', '.') }}
                        </p>

                        {{-- Countdown Timer --}}
                        <div class="bg-gray-50 rounded-lg py-3">
                            <p class="text-sm text-gray-500">Bayar sebelum</p>
                            <p id="countdown" class="text-xl font-mono font-bold text-red-600">--:--</p>
                        </div>

                        <p class="text-xs text-gray-400">
                            Scan QRIS di atas menggunakan aplikasi e-wallet atau m-banking apapun.
                            Status akan otomatis terupdate setelah pembayaran berhasil.
                        </p>
                    </div>
                @elseif ($order->status === 'expired')
                    <div class="text-center text-red-600">
                        <p>Waktu pembayaran telah habis. Silakan buat pesanan baru.</p>
                    </div>
                @elseif (in_array($order->status, ['paid', 'processing', 'completed']))
                    <div class="text-center text-green-600">
                        <p>Pembayaran berhasil diterima. Pesanan Anda sedang diproses.</p>
                    </div>
                @endif

                {{-- Auto-refresh polling status setiap 5 detik (sementara, sebelum webhook) --}}
                <div class="text-center">
                    <a href="{{ route('order.show', $order->invoice_number) }}"
                       class="text-sm text-indigo-600 hover:underline">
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
