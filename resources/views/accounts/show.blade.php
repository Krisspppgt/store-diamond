<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-semibold text-xl text-brand-text tracking-wide">
            {{ $gameAccount->title }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4">

            <div class="bg-brand-surface rounded-xl border border-brand-surfacelight overflow-hidden">

                @if ($gameAccount->images->count() > 0)
                    <div class="grid grid-cols-{{ min($gameAccount->images->count(), 3) }} gap-1">
                        @foreach ($gameAccount->images as $image)
                            <img src="{{ Storage::url($image->image_path) }}"
                                 alt="Foto akun" class="w-full h-56 object-cover">
                        @endforeach
                    </div>
                @endif

                <div class="p-6 space-y-4">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm text-brand-muted">Rank</p>
                            <p class="font-semibold text-brand-text">{{ $gameAccount->rank }}</p>
                        </div>
                        <p class="text-2xl font-display font-bold text-brand-cyan">
                            Rp{{ number_format($gameAccount->price, 0, ',', '.') }}
                        </p>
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

                    <div class="space-y-3">
                        @php
                            $sellerMessage = rawurlencode("Halo, saya tertarik dengan akun \"{$gameAccount->title}\" seharga Rp" . number_format($gameAccount->price, 0, ',', '.') . " yang Anda jual di KrissStore.");
                            $sellerWa = preg_replace('/^0/', '62', $gameAccount->whatsapp_number);

                            $adminMessage = rawurlencode("Halo Admin KrissStore, saya ingin menggunakan jasa rekber untuk pembelian akun \"{$gameAccount->title}\" (ID: {$gameAccount->id}) seharga Rp" . number_format($gameAccount->price, 0, ',', '.') . ".");
                            $adminWa = config('services.admin_whatsapp');
                        @endphp

                        <a href="https://wa.me/{{ $sellerWa }}?text={{ $sellerMessage }}" target="_blank"
                           class="block w-full text-center bg-green-600 text-white font-display font-semibold py-3 rounded-lg hover:bg-green-700 transition">
                            Chat Penjual via WhatsApp
                        </a>

                        <a href="https://wa.me/{{ $adminWa }}?text={{ $adminMessage }}" target="_blank"
                           class="block w-full text-center bg-transparent border-2 border-brand-cyan text-brand-cyan font-display font-semibold py-3 rounded-lg hover:bg-brand-cyan/10 transition">
                            Gunakan Jasa Rekber Admin
                        </a>

                        <p class="text-xs text-brand-muted text-center">
                            ⚠️ KrissStore tidak bertanggung jawab atas transaksi langsung antar pengguna.
                            Disarankan menggunakan jasa rekber untuk keamanan transaksi.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>