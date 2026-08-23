<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-semibold text-xl text-brand-text tracking-wide">{{ $gameAccount->title }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4">
            <div class="bg-brand-surface rounded-xl border border-brand-surfacelight overflow-hidden">
                @if ($gameAccount->images->count() > 0)
                    <div class="grid grid-cols-{{ min($gameAccount->images->count(), 3) }} gap-1">
                        @foreach ($gameAccount->images as $image)
                            <img src="{{ Storage::url($image->image_path) }}" alt="Foto akun" class="w-full h-56 object-cover">
                        @endforeach
                    </div>
                @endif

                <div class="p-6 space-y-4">
                    @if ($errors->any())
                        <div class="rounded-lg border border-red-800 bg-red-950/50 px-4 py-3 text-sm text-red-300">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm text-brand-muted">Rank</p>
                            <p class="font-semibold text-brand-text">{{ $gameAccount->rank }}</p>
                        </div>
                        <p class="text-2xl font-display font-bold text-brand-cyan">Rp{{ number_format($gameAccount->price, 0, ',', '.') }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-brand-muted mb-1">Deskripsi</p>
                        <p class="text-brand-text whitespace-pre-line">{{ $gameAccount->description }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-brand-muted">Dijual oleh</p>
                        <p class="font-medium text-brand-text">{{ $gameAccount->seller->name ?? 'Pengguna KrissStore' }}</p>
                    </div>

                    <hr class="border-brand-surfacelight">

                    @auth
                        @if ((auth()->id() === $gameAccount->seller_id || auth()->user()->isAdmin()) && $gameAccount->status !== 'sold' && ! ($gameAccount->reserved_until && $gameAccount->reserved_until->isFuture()))
                            <div class="flex flex-wrap gap-3">
                                <a href="{{ route('accounts.edit', $gameAccount) }}" class="rounded-lg border border-brand-cyan px-4 py-2 text-sm font-medium text-brand-cyan hover:bg-brand-cyan/10">Edit Iklan</a>
                                <form method="POST" action="{{ route('accounts.destroy', $gameAccount) }}" onsubmit="return confirm('Hapus iklan akun ini? Tindakan ini tidak dapat dibatalkan.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-red-700 px-4 py-2 text-sm font-medium text-red-400 hover:bg-red-950/40">Hapus Iklan</button>
                                </form>
                            </div>
                            <hr class="border-brand-surfacelight">
                        @endif
                    @endauth

                    <div class="space-y-3">
                        @php
                            $sellerMessage = rawurlencode("Halo, saya tertarik dengan akun \"{$gameAccount->title}\" seharga Rp" . number_format($gameAccount->price, 0, ',', '.') . " yang Anda jual di KrissStore.");
                            $sellerWa = preg_replace('/^0/', '62', $gameAccount->whatsapp_number);
                        @endphp

                        @if ($gameAccount->reserved_until && $gameAccount->reserved_until->isFuture())
                            <div class="rounded-lg border border-brand-gold/40 bg-brand-gold/10 px-4 py-3 text-center text-sm text-brand-gold">
                                Akun ini sedang direservasi pembeli lain. Coba lagi setelah {{ $gameAccount->reserved_until->format('H:i') }} WIB.
                            </div>
                        @elseif ($gameAccount->status === 'listed')
                            @auth
                                @if (auth()->id() !== $gameAccount->seller_id)
                                    <form method="POST" action="{{ route('accounts.purchase', $gameAccount) }}" class="rounded-xl border border-brand-cyan/40 bg-brand-cyan/5 p-4 space-y-3">
                                        @csrf
                                        <div>
                                            <label class="block text-sm text-brand-muted mb-1" for="whatsapp_number">Nomor WhatsApp Pembeli</label>
                                            <input id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number') }}" required placeholder="08xxxxxxxxxx" class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text focus:border-brand-cyan focus:ring-brand-cyan">
                                        </div>
                                        <button type="submit" class="block w-full bg-brand-cyan text-brand-bg font-display font-semibold py-3 rounded-lg hover:opacity-90 transition">Beli Aman dengan Rekber</button>
                                        <p class="text-xs text-brand-muted text-center">Dana ditahan sementara. Akun dikunci selama 15 menit saat menunggu pembayaran.</p>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="block w-full text-center bg-brand-cyan text-brand-bg font-display font-semibold py-3 rounded-lg hover:opacity-90 transition">Masuk untuk Beli Aman dengan Rekber</a>
                            @endauth

                            <a href="https://wa.me/{{ $sellerWa }}?text={{ $sellerMessage }}" target="_blank" rel="noopener" class="block w-full text-center border border-green-600 text-green-400 font-display font-semibold py-3 rounded-lg hover:bg-green-600/10 transition">Tanya Penjual via WhatsApp</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
