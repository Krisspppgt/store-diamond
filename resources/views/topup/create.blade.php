<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-semibold text-xl text-brand-text tracking-wide">
            Top Up Diamond MLBB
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

            <form action="{{ route('topup.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Section Data Akun -->
                <div class="bg-brand-surface rounded-xl border border-brand-surfacelight p-5 space-y-4">
                    <h2 class="font-display font-semibold text-brand-text">Data Akun</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm text-brand-muted mb-1">User ID</label>
                            <input type="text" name="game_user_id" id="game_user_id" value="{{ old('game_user_id') }}"
                                class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text focus:border-brand-cyan focus:ring-brand-cyan"
                                placeholder="123456789" required>
                        </div>
                        <div>
                            <label class="block text-sm text-brand-muted mb-1">Zone ID</label>
                            <input type="text" name="game_zone_id" id="game_zone_id" value="{{ old('game_zone_id') }}"
                                class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text focus:border-brand-cyan focus:ring-brand-cyan"
                                placeholder="1234" required>
                        </div>
                    </div>

                    <div id="nickname-result" class="text-sm hidden"></div>
                </div>

                <!-- Section Pilih Nominal Diamond -->
                <div class="bg-brand-surface rounded-xl border border-brand-surfacelight p-5">
                    <h2 class="font-display font-semibold text-brand-text mb-4">Pilih Nominal Diamond</h2>
                    <div class="grid grid-cols-3 gap-3">
                        @foreach ($products as $product)
                            <label class="relative cursor-pointer">
                                <input type="radio" name="diamond_product_id" value="{{ $product->id }}"
                                    class="peer sr-only" required>
                                <div class="border-2 border-brand-surfacelight rounded-lg p-3 text-center
                                            peer-checked:border-brand-cyan peer-checked:bg-brand-cyan/10 transition">
                                    <p class="font-display font-semibold text-sm text-brand-text">{{ $product->diamond_amount }} 💎</p>
                                    <p class="text-xs text-brand-muted mt-1">
                                        Rp{{ number_format($product->price, 0, ',', '.') }}
                                    </p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Section Nomor WhatsApp -->
                <div class="bg-brand-surface rounded-xl border border-brand-surfacelight p-5">
                    <label class="block text-sm text-brand-muted mb-1">Nomor WhatsApp Aktif</label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number') }}"
                        class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text focus:border-brand-cyan focus:ring-brand-cyan"
                        placeholder="08xxxxxxxxxx" required>
                    <p class="text-xs text-brand-muted mt-1">Untuk notifikasi status pesanan</p>
                </div>

                <button type="submit"
                    class="w-full bg-brand-cyan text-brand-bg font-display font-semibold text-lg py-3 rounded-lg hover:opacity-90 transition">
                    Lanjut ke Pembayaran
                </button>
            </form>

        </div>
    </div>

    <!-- Script Check Nickname -->
    <script>
        const userIdInput = document.getElementById('game_user_id');
        const zoneIdInput = document.getElementById('game_zone_id');
        const resultBox = document.getElementById('nickname-result');
        let debounceTimer;

        function checkNickname() {
            const userId = userIdInput.value.trim();
            const zoneId = zoneIdInput.value.trim();

            if (!userId || !zoneId) {
                resultBox.classList.add('hidden');
                return;
            }

            resultBox.classList.remove('hidden');
            resultBox.className = 'text-sm text-brand-muted';
            resultBox.innerText = 'Mengecek akun...';

            fetch("{{ route('topup.check-nickname') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ game_user_id: userId, game_zone_id: zoneId }),
            })
            .then(res => res.json())
            .then(data => {
                if (data.valid) {
                    resultBox.className = 'text-sm text-green-400';
                    resultBox.innerText = 'Akun ditemukan: ' + data.nickname;
                } else {
                    resultBox.className = 'text-sm text-red-400';
                    resultBox.innerText = 'Akun tidak ditemukan, cek kembali User ID & Zone ID';
                }
            })
            .catch(() => {
                resultBox.className = 'text-sm text-brand-muted';
                resultBox.innerText = 'Gagal mengecek akun, tapi Anda tetap bisa lanjut submit.';
            });
        }

        userIdInput.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(checkNickname, 800);
        });
        zoneIdInput.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(checkNickname, 800);
        });
    </script>
</x-app-layout>