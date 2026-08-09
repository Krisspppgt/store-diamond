<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Jual Akun MLBB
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

            <form action="{{ route('accounts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-4">
                    <h2 class="font-semibold text-gray-700">Informasi Akun</h2>

                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Judul Iklan</label>
                        <input type="text" name="title" value="{{ old('title') }}"
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="contoh: Akun Mythic Full Skin Epic" required>
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Rank</label>
                        <input type="text" name="rank" value="{{ old('rank') }}"
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="contoh: Mythical Glory" required>
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Deskripsi</label>
                        <textarea name="description" rows="4"
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Jelaskan detail akun: jumlah skin, hero, item langka, dll" required>{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Harga (Rp)</label>
                        <input type="number" name="price" value="{{ old('price') }}"
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="500000" min="10000" required>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-4">
                    <h2 class="font-semibold text-gray-700">Data Login Akun</h2>

                    <div class="bg-blue-50 border border-blue-100 rounded-lg p-3 text-xs text-blue-700">
                        🔒 Data login ini <strong>tidak akan ditampilkan publik</strong> — hanya dienkripsi dan
                        disimpan untuk keperluan verifikasi admin sebelum akun ditayangkan.
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Email/Username & Password</label>
                        <input type="text" name="game_login" value="{{ old('game_login') }}"
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="contoh: email@gmail.com | password123" required>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-4">
                    <h2 class="font-semibold text-gray-700">Bukti Foto (Rank, Skin, dll)</h2>
                    <input type="file" name="images[]" multiple accept="image/*"
                        class="w-full text-sm text-gray-600" required>
                    <p class="text-xs text-gray-400">Maksimal 5 foto, masing-masing maks. 2MB</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <label class="block text-sm text-gray-600 mb-1">Nomor WhatsApp Anda</label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number') }}"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="08xxxxxxxxxx" required>
                    <p class="text-xs text-gray-400 mt-1">Calon pembeli akan menghubungi nomor ini</p>
                </div>

                <button type="submit"
                    class="w-full bg-indigo-600 text-white font-semibold py-3 rounded-lg hover:bg-indigo-700 transition">
                    Ajukan Akun untuk Dijual
                </button>
            </form>

        </div>
    </div>
</x-app-layout>
