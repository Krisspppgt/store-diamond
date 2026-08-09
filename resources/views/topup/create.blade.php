<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Top Up Diamond MLBB
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4">

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('topup.store') }}" method="POST" class="space-y-6">
                @csrf

                {{-- Data Akun Game --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-4">
                    <h2 class="font-semibold text-gray-700">Data Akun</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">User ID</label>
                            <input type="text" name="game_user_id" value="{{ old('game_user_id') }}"
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="123456789" required>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Zone ID</label>
                            <input type="text" name="game_zone_id" value="{{ old('game_zone_id') }}"
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="1234" required>
                        </div>
                    </div>
                </div>

                {{-- Pilihan Nominal --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <h2 class="font-semibold text-gray-700 mb-4">Pilih Nominal Diamond</h2>
                    <div class="grid grid-cols-3 gap-3">
                        @foreach ($products as $product)
                            <label class="relative cursor-pointer">
                                <input type="radio" name="diamond_product_id" value="{{ $product->id }}"
                                    class="peer sr-only" required>
                                <div class="border-2 border-gray-200 rounded-lg p-3 text-center
                                            peer-checked:border-indigo-600 peer-checked:bg-indigo-50 transition">
                                    <p class="font-semibold text-sm">{{ $product->diamond_amount }} 💎</p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Rp{{ number_format($product->price, 0, ',', '.') }}
                                    </p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- No. WhatsApp --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <label class="block text-sm text-gray-600 mb-1">Nomor WhatsApp Aktif</label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number') }}"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="08xxxxxxxxxx" required>
                    <p class="text-xs text-gray-400 mt-1">Untuk notifikasi status pesanan</p>
                </div>

                <button type="submit"
                    class="w-full bg-indigo-600 text-white font-semibold py-3 rounded-lg hover:bg-indigo-700 transition">
                    Lanjut ke Pembayaran
                </button>
            </form>

        </div>
    </div>
</x-app-layout>
