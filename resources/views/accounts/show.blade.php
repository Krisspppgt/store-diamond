<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $gameAccount->title }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4">

            <div class="bg-white rounded-xl shadow-sm overflow-hidden">

                {{-- Galeri Foto --}}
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
                            <p class="text-sm text-gray-500">Rank</p>
                            <p class="font-semibold">{{ $gameAccount->rank }}</p>
                        </div>
                        <p class="text-2xl font-bold text-indigo-600">
                            Rp{{ number_format($gameAccount->price, 0, ',', '.') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 mb-1">Deskripsi</p>
                        <p class="text-gray-700 whitespace-pre-line">{{ $gameAccount->description }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Dijual oleh</p>
                        <p class="font-medium">{{ $gameAccount->seller->name ?? 'Pengguna KrissStore' }}</p>
                    </div>

                    <hr>

                    {{-- Tombol Aksi WhatsApp --}}
                    <div class="space-y-3">
                        @php
                            $sellerMessage = rawurlencode("Halo, saya tertarik dengan akun \"{$gameAccount->title}\" seharga Rp" . number_format($gameAccount->price, 0, ',', '.') . " yang Anda jual di KrissStore.");
                            $sellerWa = preg_replace('/^0/', '62', $gameAccount->whatsapp_number);

                            $adminMessage = rawurlencode("Halo Admin KrissStore, saya ingin menggunakan jasa rekber untuk pembelian akun \"{$gameAccount->title}\" (ID: {$gameAccount->id}) seharga Rp" . number_format($gameAccount->price, 0, ',', '.') . ".");
                            $adminWa = config('services.admin_whatsapp');
                        @endphp

                        <a href="https://wa.me/{{ $sellerWa }}?text={{ $sellerMessage }}" target="_blank"
                           class="block w-full text-center bg-green-600 text-white font-semibold py-3 rounded-lg hover:bg-green-700 transition">
                            Chat Penjual via WhatsApp
                        </a>

                        <a href="https://wa.me/{{ $adminWa }}?text={{ $adminMessage }}" target="_blank"
                           class="block w-full text-center bg-white border-2 border-indigo-600 text-indigo-600 font-semibold py-3 rounded-lg hover:bg-indigo-50 transition">
                            Gunakan Jasa Rekber Admin
                        </a>

                        <p class="text-xs text-gray-400 text-center">
                            ⚠️ KrissStore tidak bertanggung jawab atas transaksi langsung antar pengguna.
                            Disarankan menggunakan jasa rekber untuk keamanan transaksi.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
