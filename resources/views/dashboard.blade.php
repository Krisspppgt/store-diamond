<x-app-layout>
    <x-slot name="header">
        <h1 class="font-display font-semibold text-xl text-brand-text tracking-wide">Dashboard</h1>
    </x-slot>

    @php
        $statusMeta = [
            'pending' => ['label' => 'Menunggu Bayar', 'class' => 'border-brand-gold/50 bg-brand-gold/10 text-brand-gold'],
            'paid' => ['label' => 'Sudah Dibayar', 'class' => 'border-brand-cyan/50 bg-brand-cyan/10 text-brand-cyan'],
            'processing' => ['label' => 'Diproses', 'class' => 'border-brand-cyan/50 bg-brand-cyan/10 text-brand-cyan'],
            'completed' => ['label' => 'Selesai', 'class' => 'border-green-500/50 bg-green-500/10 text-green-400'],
            'expired' => ['label' => 'Kedaluwarsa', 'class' => 'border-red-500/50 bg-red-500/10 text-red-400'],
            'failed' => ['label' => 'Gagal', 'class' => 'border-red-500/50 bg-red-500/10 text-red-400'],
            'cancelled' => ['label' => 'Dibatalkan', 'class' => 'border-red-500/50 bg-red-500/10 text-red-400'],
        ];
        $typeLabels = ['topup' => 'Top Up Diamond', 'joki' => 'Jasa Joki', 'account' => 'Beli Akun'];
    @endphp

    <div class="py-8 sm:py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="rounded-xl border border-brand-cyan/40 bg-brand-cyan/10 p-4 sm:flex sm:items-center sm:justify-between">
                <div>
                    <p class="font-display font-semibold text-brand-text">Selamat datang, {{ auth()->user()->name }}.</p>
                    <p class="mt-1 text-sm text-brand-muted">Pantau transaksi dan kelola layanan akunmu di satu tempat.</p>
                </div>
                <a href="{{ route('profile.edit') }}" class="mt-3 inline-flex text-sm font-medium text-brand-cyan hover:underline sm:mt-0">Kelola profil →</a>
            </div>

            <div class="mt-5 grid gap-5 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)]">
                <section class="rounded-xl border border-brand-surfacelight bg-brand-surface p-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-brand-gold/15 font-display font-bold text-brand-gold">
                            {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <h2 class="font-display font-semibold text-brand-text">{{ auth()->user()->name }}</h2>
                            <p class="text-sm text-brand-muted">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                    <div class="mt-4 border-t border-brand-surfacelight pt-4 text-sm text-brand-muted">
                        Bergabung sejak {{ auth()->user()->created_at->translatedFormat('d M Y') }}
                    </div>
                </section>

                <section class="rounded-xl border border-brand-surfacelight bg-brand-surface p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-brand-muted">Akses cepat</p>
                            <h2 class="mt-1 font-display font-semibold text-brand-text">Butuh layanan?</h2>
                        </div>
                        <span class="text-2xl text-brand-gold">◆</span>
                    </div>
                    <div class="mt-4 grid grid-cols-3 gap-2 text-center text-xs">
                        <a href="{{ route('topup.create') }}" class="rounded-lg border border-brand-surfacelight p-3 text-brand-muted hover:border-brand-cyan hover:text-brand-cyan transition">Top Up</a>
                        <a href="{{ route('joki.create') }}" class="rounded-lg border border-brand-surfacelight p-3 text-brand-muted hover:border-brand-gold hover:text-brand-gold transition">Jasa Joki</a>
                        <a href="{{ route('accounts.index') }}" class="rounded-lg border border-brand-surfacelight p-3 text-brand-muted hover:border-brand-cyan hover:text-brand-cyan transition">Jual Akun</a>
                    </div>
                </section>
            </div>

            <section class="mt-8">
                <div class="mb-3 flex items-end justify-between">
                    <div>
                        <p class="font-mono text-xs tracking-[0.16em] text-brand-gold">{{ $today->translatedFormat('d F Y') }}</p>
                        <h2 class="mt-1 font-display font-semibold text-lg text-brand-text">Transaksi Hari Ini</h2>
                    </div>
                    <a href="{{ route('order.tracking.form') }}" class="text-sm text-brand-cyan hover:underline">Lacak pesanan</a>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-brand-surfacelight bg-brand-surface p-5 text-center">
                        <p class="font-display text-3xl font-bold text-brand-text">{{ $stats['total_transactions'] }}</p>
                        <p class="mt-1 text-xs text-brand-muted">Total Transaksi</p>
                    </div>
                    <div class="rounded-xl border border-brand-surfacelight bg-brand-surface p-5 text-center">
                        <p class="font-display text-2xl font-bold text-brand-text">Rp{{ number_format($stats['total_sales'], 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-brand-muted">Total Penjualan</p>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <div class="rounded-lg border border-brand-gold/50 bg-brand-gold/10 p-4 text-center"><p class="font-display text-2xl font-bold text-brand-gold">{{ $stats['pending'] }}</p><p class="mt-1 text-xs text-brand-muted">Menunggu</p></div>
                    <div class="rounded-lg border border-brand-cyan/50 bg-brand-cyan/10 p-4 text-center"><p class="font-display text-2xl font-bold text-brand-cyan">{{ $stats['processing'] }}</p><p class="mt-1 text-xs text-brand-muted">Dalam Proses</p></div>
                    <div class="rounded-lg border border-green-500/50 bg-green-500/10 p-4 text-center"><p class="font-display text-2xl font-bold text-green-400">{{ $stats['completed'] }}</p><p class="mt-1 text-xs text-brand-muted">Selesai</p></div>
                    <div class="rounded-lg border border-red-500/50 bg-red-500/10 p-4 text-center"><p class="font-display text-2xl font-bold text-red-400">{{ $stats['failed'] }}</p><p class="mt-1 text-xs text-brand-muted">Gagal</p></div>
                </div>
            </section>

            <section class="mt-8 overflow-hidden rounded-xl border border-brand-surfacelight bg-brand-surface">
                <div class="flex items-center justify-between border-b border-brand-surfacelight px-5 py-4">
                    <div>
                        <h2 class="font-display font-semibold text-brand-text">Riwayat Transaksi Hari Ini</h2>
                        <p class="mt-1 text-sm text-brand-muted">Maksimal 8 transaksi terbaru.</p>
                    </div>
                </div>

                @if ($recentOrders->isEmpty())
                    <div class="px-5 py-12 text-center">
                        <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-brand-cyan/10 text-xl text-brand-cyan">▥</div>
                        <p class="mt-4 font-display font-semibold text-brand-text">Belum ada transaksi hari ini</p>
                        <p class="mt-1 text-sm text-brand-muted">Pesanan yang kamu buat hari ini akan tampil di sini.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[680px] text-left text-sm">
                            <thead class="border-b border-brand-surfacelight text-xs text-brand-muted">
                                <tr><th class="px-5 py-3 font-medium">Invoice</th><th class="px-4 py-3 font-medium">Layanan</th><th class="px-4 py-3 font-medium">Harga</th><th class="px-4 py-3 font-medium">Waktu</th><th class="px-4 py-3 font-medium">Status</th><th class="px-5 py-3"></th></tr>
                            </thead>
                            <tbody>
                                @foreach ($recentOrders as $order)
                                    @php $status = $statusMeta[$order->status] ?? ['label' => ucfirst($order->status), 'class' => 'border-brand-surfacelight text-brand-muted']; @endphp
                                    <tr class="border-b border-brand-surfacelight last:border-0">
                                        <td class="px-5 py-4 font-mono text-xs text-brand-text">{{ $order->invoice_number }}</td>
                                        <td class="px-4 py-4 text-brand-text">{{ $typeLabels[$order->order_type] ?? $order->order_type }}</td>
                                        <td class="px-4 py-4 text-brand-text">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                                        <td class="px-4 py-4 text-brand-muted">{{ $order->created_at->timezone('Asia/Jakarta')->format('H:i') }}</td>
                                        <td class="px-4 py-4"><span class="rounded-full border px-2 py-1 text-xs {{ $status['class'] }}">{{ $status['label'] }}</span></td>
                                        <td class="px-5 py-4 text-right"><a href="{{ route('order.show', $order->invoice_number) }}" class="text-brand-cyan hover:underline">Detail</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
