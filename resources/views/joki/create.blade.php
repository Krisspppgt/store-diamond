<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-semibold text-xl text-brand-text tracking-wide">
            Jasa Joki MLBB
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4">

            @if ($errors->any())
                <div class="bg-red-950/50 border border-red-800 text-red-300 px-4 py-3 rounded-lg mb-4">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('joki.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="bg-brand-surface rounded-xl border border-brand-surfacelight p-5">
                    <h2 class="font-display font-semibold text-brand-text mb-4">Pilih Paket Joki</h2>
                    <div class="space-y-3">
                        @foreach ($packages as $package)
                            <label class="relative cursor-pointer block">
                                <input type="radio" name="joki_package_id" value="{{ $package->id }}"
                                    class="peer sr-only" required>
                                <div class="border-2 border-brand-surfacelight rounded-lg p-4 flex justify-between items-center
                                            peer-checked:border-brand-gold peer-checked:bg-brand-gold/10 transition">
                                    <div>
                                        <p class="font-display font-semibold text-sm text-brand-text">{{ $package->name }}</p>
                                        @if ($package->star_range)
                                            <p class="text-xs text-brand-muted">{{ $package->star_range }}</p>
                                        @endif
                                    </div>
                                    <p class="font-display font-semibold text-brand-gold">
                                        Rp{{ number_format($package->price, 0, ',', '.') }}
                                    </p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="bg-brand-surface rounded-xl border border-brand-surfacelight p-5 space-y-4">
                    <h2 class="font-display font-semibold text-brand-text">Data Login Akun</h2>

                    <div class="bg-brand-cyan/10 border border-brand-cyan/30 rounded-lg p-3 text-xs text-brand-cyan">
                        🔒 Data login Anda akan <strong>dienkripsi</strong> dan hanya bisa diakses oleh tim kami
                        untuk keperluan pengerjaan joki. Sangat disarankan mengganti password akun setelah joki selesai.
                    </div>

                    <div>
                        <label class="block text-sm text-brand-muted mb-1">Email/Username & Password</label>
                        <input type="text" name="game_login" value="{{ old('game_login') }}"
                            class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text focus:border-brand-cyan focus:ring-brand-cyan"
                            placeholder="contoh: email@gmail.com | password123" required>
                        <p class="text-xs text-brand-muted mt-1">Format bebas, pastikan jelas dan lengkap</p>
                    </div>
                </div>

                <div class="bg-brand-surface rounded-xl border border-brand-surfacelight p-5 space-y-4">
                    <h2 class="font-display font-semibold text-brand-text">Request Tambahan (Opsional)</h2>

                    <div>
                        <label class="block text-sm text-brand-muted mb-1">Hero yang Diinginkan</label>
                        <input type="text" name="hero_request" value="{{ old('hero_request') }}"
                            class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text focus:border-brand-cyan focus:ring-brand-cyan"
                            placeholder="contoh: Fanny, Gusion">
                    </div>

                    <div>
                        <label class="block text-sm text-brand-muted mb-1">Catatan Tambahan</label>
                        <textarea name="notes" rows="3"
                            class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text focus:border-brand-cyan focus:ring-brand-cyan"
                            placeholder="contoh: main jam malam saja, jangan war di rank tertentu">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="bg-brand-surface rounded-xl border border-brand-surfacelight p-5">
                    <label class="block text-sm text-brand-muted mb-1">Nomor WhatsApp Aktif</label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number') }}"
                        class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text focus:border-brand-cyan focus:ring-brand-cyan"
                        placeholder="08xxxxxxxxxx" required>
                    <p class="text-xs text-brand-muted mt-1">Untuk koordinasi progress joki</p>
                </div>

                <button type="submit"
                    class="w-full bg-brand-gold text-brand-bg font-display font-semibold text-lg py-3 rounded-lg hover:opacity-90 transition">
                    Lanjut ke Pembayaran
                </button>
            </form>

        </div>
    </div>
</x-app-layout>