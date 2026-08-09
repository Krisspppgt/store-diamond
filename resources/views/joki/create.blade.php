<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Jasa Joki MLBB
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

            <form action="{{ route('joki.store') }}" method="POST" class="space-y-6">
                @csrf

                {{-- Pilihan Paket --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <h2 class="font-semibold text-gray-700 mb-4">Pilih Paket Joki</h2>
                    <div class="space-y-3">
                        @foreach ($packages as $package)
                            <label class="relative cursor-pointer block">
                                <input type="radio" name="joki_package_id" value="{{ $package->id }}"
                                    class="peer sr-only" required>
                                <div class="border-2 border-gray-200 rounded-lg p-4 flex justify-between items-center
                                            peer-checked:border-indigo-600 peer-checked:bg-indigo-50 transition">
                                    <div>
                                        <p class="font-semibold text-sm">{{ $package->name }}</p>
                                        @if ($package->star_range)
                                            <p class="text-xs text-gray-500">{{ $package->star_range }}</p>
                                        @endif
                                    </div>
                                    <p class="font-semibold text-indigo-600">
                                        Rp{{ number_format($package->price, 0, ',', '.') }}
                                    </p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Data Login Game --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-4">
                    <h2 class="font-semibold text-gray-700">Data Login Akun</h2>

                    <div class="bg-blue-50 border border-blue-100 rounded-lg p-3 text-xs text-blue-700">
                        🔒 Data login Anda akan <strong>dienkripsi</strong> dan hanya bisa diakses oleh tim kami
                        untuk keperluan pengerjaan joki. Sangat disarankan untuk mengganti password akun Anda
                        setelah proses joki selesai.
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Email/Username & Password</label>
                        <input type="text" name="game_login" value="{{ old('game_login') }}"
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="contoh: email@gmail.com | password123" required>
                        <p class="text-xs text-gray-400 mt-1">Format bebas, pastikan jelas dan lengkap</p>
                    </div>
                </div>

                {{-- Request Tambahan --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-4">
                    <h2 class="font-semibold text-gray-700">Request Tambahan (Opsional)</h2>

                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Hero yang Diinginkan</label>
                        <input type="text" name="hero_request" value="{{ old('hero_request') }}"
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="contoh: Fanny, Gusion">
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Catatan Tambahan</label>
                        <textarea name="notes" rows="3"
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="contoh: main jam malam saja, jangan war di rank tertentu, dll">{{ old('notes') }}</textarea>
                    </div>
                </div>

                {{-- No. WhatsApp --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <label class="block text-sm text-gray-600 mb-1">Nomor WhatsApp Aktif</label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number') }}"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="08xxxxxxxxxx" required>
                    <p class="text-xs text-gray-400 mt-1">Untuk koordinasi progress joki</p>
                </div>

                <button type="submit"
                    class="w-full bg-indigo-600 text-white font-semibold py-3 rounded-lg hover:bg-indigo-700 transition">
                    Lanjut ke Pembayaran
                </button>
            </form>

        </div>
    </div>
</x-app-layout>
