<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-semibold text-xl text-brand-text tracking-wide">Edit Iklan Akun</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4">
            @if ($errors->any())
                <div class="bg-red-950/50 border border-red-800 text-red-300 px-4 py-3 rounded-lg mb-4">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('accounts.update', $gameAccount) }}" method="POST" class="space-y-6">
                @csrf
                @method('PATCH')
                <div class="bg-brand-surface rounded-xl border border-brand-surfacelight p-5 space-y-4">
                    <div>
                        <label class="block text-sm text-brand-muted mb-1" for="title">Judul Iklan</label>
                        <input id="title" type="text" name="title" value="{{ old('title', $gameAccount->title) }}" required class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text focus:border-brand-cyan focus:ring-brand-cyan">
                    </div>
                    <div>
                        <label class="block text-sm text-brand-muted mb-1" for="rank">Rank</label>
                        <input id="rank" type="text" name="rank" value="{{ old('rank', $gameAccount->rank) }}" required class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text focus:border-brand-cyan focus:ring-brand-cyan">
                    </div>
                    <div>
                        <label class="block text-sm text-brand-muted mb-1" for="description">Deskripsi</label>
                        <textarea id="description" name="description" rows="5" required class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text focus:border-brand-cyan focus:ring-brand-cyan">{{ old('description', $gameAccount->description) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm text-brand-muted mb-1" for="price">Harga (Rp)</label>
                        <input id="price" type="number" name="price" value="{{ old('price', $gameAccount->price) }}" min="10000" required class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text focus:border-brand-cyan focus:ring-brand-cyan">
                    </div>
                    <div>
                        <label class="block text-sm text-brand-muted mb-1" for="whatsapp_number">Nomor WhatsApp</label>
                        <input id="whatsapp_number" type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $gameAccount->whatsapp_number) }}" required class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text focus:border-brand-cyan focus:ring-brand-cyan">
                    </div>
                </div>

                <div class="bg-brand-surface rounded-xl border border-brand-surfacelight p-5 space-y-2">
                    <label class="block text-sm text-brand-muted" for="game_login">Data Login Baru <span class="text-brand-muted">(opsional)</span></label>
                    <input id="game_login" type="text" name="game_login" placeholder="Isi hanya jika data login berubah" class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text focus:border-brand-cyan focus:ring-brand-cyan">
                    <p class="text-xs text-brand-muted">Data login tetap terenkripsi dan tidak ditampilkan kepada publik.</p>
                </div>

                <p class="rounded-lg border border-brand-gold/30 bg-brand-gold/10 px-4 py-3 text-sm text-brand-gold">Setelah disimpan, iklan akan menunggu review admin sebelum kembali tampil di katalog.</p>
                <button type="submit" class="w-full bg-brand-cyan text-brand-bg font-display font-semibold text-lg py-3 rounded-lg hover:opacity-90">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</x-app-layout>
