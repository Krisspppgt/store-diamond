<x-app-layout>
    <x-slot name="header">
        <h1 class="font-display text-xl font-semibold tracking-wide text-brand-text">Kalkulator MLBB</h1>
    </x-slot>

    <div class="py-8 sm:py-12" x-data="mlCalculator()">
        <div class="max-w-5xl mx-auto px-4 sm:px-6">
            <div class="text-center" data-reveal>
                <p class="font-mono text-xs tracking-[.24em] text-brand-gold">TOOLS UNTUK PLAYER MLBB</p>
                <h2 class="mt-2 font-display text-3xl font-bold text-brand-text sm:text-4xl">Hitung dulu, gas kemudian.</h2>
                <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-brand-muted">Gunakan kalkulator untuk merencanakan diamond, target win rate, atau rentang harga akunmu.</p>
            </div>

            <div class="mt-8 flex overflow-x-auto rounded-xl border border-brand-surfacelight bg-brand-surface p-1" role="tablist">
                <button type="button" @click="tab = 'winrate'" :class="tab === 'winrate' ? 'bg-brand-cyan text-brand-bg' : 'text-brand-muted hover:text-brand-text'" class="min-w-max flex-1 rounded-lg px-4 py-2.5 text-sm font-medium transition">Win Rate</button>
                <button type="button" @click="tab = 'wheel'" :class="tab === 'wheel' ? 'bg-brand-cyan text-brand-bg' : 'text-brand-muted hover:text-brand-text'" class="min-w-max flex-1 rounded-lg px-4 py-2.5 text-sm font-medium transition">Magic Wheel</button>
                <button type="button" @click="tab = 'account'" :class="tab === 'account' ? 'bg-brand-cyan text-brand-bg' : 'text-brand-muted hover:text-brand-text'" class="min-w-max flex-1 rounded-lg px-4 py-2.5 text-sm font-medium transition">Harga Akun</button>
            </div>

            <section x-show="tab === 'winrate'" x-transition.opacity.duration.250ms class="mt-5 grid gap-5 lg:grid-cols-[1.25fr_.75fr]">
                <div class="rounded-xl border border-brand-surfacelight bg-brand-surface p-5 sm:p-7">
                    <p class="font-mono text-xs tracking-[.18em] text-brand-cyan">KALKULATOR WIN RATE</p>
                    <h3 class="mt-2 font-display text-2xl font-semibold text-brand-text">Kejar target win rate</h3>
                    <div class="mt-6 grid gap-4 sm:grid-cols-3">
                        <label class="text-sm text-brand-muted">Total match<input x-model.number="wr.matches" type="number" min="1" class="mt-1.5 w-full rounded-lg border-brand-surfacelight bg-brand-bg text-brand-text focus:border-brand-cyan focus:ring-brand-cyan"></label>
                        <label class="text-sm text-brand-muted">Win rate sekarang (%)<input x-model.number="wr.current" type="number" min="0" max="100" step=".01" class="mt-1.5 w-full rounded-lg border-brand-surfacelight bg-brand-bg text-brand-text focus:border-brand-cyan focus:ring-brand-cyan"></label>
                        <label class="text-sm text-brand-muted">Target win rate (%)<input x-model.number="wr.target" type="number" min="1" max="100" step=".01" class="mt-1.5 w-full rounded-lg border-brand-surfacelight bg-brand-bg text-brand-text focus:border-brand-cyan focus:ring-brand-cyan"></label>
                    </div>
                </div>
                <div class="rounded-xl border border-brand-cyan/35 bg-brand-cyan/10 p-5 sm:p-7">
                    <p class="text-sm text-brand-muted">Kemenangan tambahan yang dibutuhkan</p>
                    <template x-if="winsNeeded !== null"><p class="mt-3 font-display text-5xl font-bold text-brand-cyan" x-text="winsNeeded"></p></template>
                    <template x-if="winsNeeded === null"><p class="mt-3 font-display text-xl font-semibold text-brand-text">Target tidak dapat dicapai</p></template>
                    <p class="mt-3 text-sm leading-relaxed text-brand-muted" x-text="winRateMessage"></p>
                </div>
            </section>

            <section x-show="tab === 'wheel'" x-transition.opacity.duration.250ms class="mt-5 grid gap-5 lg:grid-cols-[1.25fr_.75fr]">
                <div class="rounded-xl border border-brand-surfacelight bg-brand-surface p-5 sm:p-7">
                    <p class="font-mono text-xs tracking-[.18em] text-brand-gold">KALKULATOR MAGIC WHEEL</p>
                    <h3 class="mt-2 font-display text-2xl font-semibold text-brand-text">Estimasi diamond skin Legend</h3>
                    <label class="mt-7 block text-sm text-brand-muted">Magic Point saat ini: <span class="font-mono text-brand-text" x-text="wheel.points"></span>/200
                        <input x-model.number="wheel.points" type="range" min="0" max="200" class="mt-3 w-full accent-brand-cyan">
                    </label>
                    <label class="mt-6 block text-sm text-brand-muted">Star Point saat ini: <span class="font-mono text-brand-text" x-text="wheel.stars"></span>/100
                        <input x-model.number="wheel.stars" type="range" min="0" max="100" class="mt-3 w-full accent-brand-gold">
                    </label>
                    <p class="mt-6 text-xs leading-relaxed text-brand-muted">Perhitungan ini adalah estimasi konservatif. Hasil draw, promo, dan event di dalam game dapat mengubah kebutuhan diamond.</p>
                </div>
                <div class="rounded-xl border border-brand-gold/35 bg-brand-gold/10 p-5 sm:p-7">
                    <p class="text-sm text-brand-muted">Estimasi maksimal diamond tersisa</p>
                    <p class="mt-3 font-display text-5xl font-bold text-brand-gold" x-text="formatNumber(wheelDiamonds)"></p>
                    <p class="mt-3 text-sm text-brand-muted"><span x-text="wheelRemaining"></span> Magic Point lagi menuju skin Legend.</p>
                    <a href="{{ route('topup.create') }}" class="mt-6 inline-flex rounded-lg bg-brand-cyan px-4 py-2.5 font-display font-semibold text-brand-bg">Top Up Diamond →</a>
                </div>
            </section>

            <section x-show="tab === 'account'" x-transition.opacity.duration.250ms class="mt-5 grid gap-5 lg:grid-cols-[1.25fr_.75fr]">
                <div class="rounded-xl border border-brand-surfacelight bg-brand-surface p-5 sm:p-7">
                    <p class="font-mono text-xs tracking-[.18em] text-brand-cyan">ESTIMASI HARGA AKUN</p>
                    <h3 class="mt-2 font-display text-2xl font-semibold text-brand-text">Nilai koleksi akunmu</h3>
                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <label class="text-sm text-brand-muted">Rank tertinggi<select x-model="account.rank" class="mt-1.5 w-full rounded-lg border-brand-surfacelight bg-brand-bg text-brand-text focus:border-brand-cyan focus:ring-brand-cyan"><option value="0">Warrior / Elite</option><option value="40">Master / Grandmaster</option><option value="90">Epic</option><option value="140">Legend</option><option value="200">Mythic</option><option value="280">Mythical Honor</option><option value="380">Mythical Glory</option><option value="480">Mythical Immortal</option></select></label>
                        <label class="text-sm text-brand-muted">Keamanan akun<select x-model="account.security" class="mt-1.5 w-full rounded-lg border-brand-surfacelight bg-brand-bg text-brand-text focus:border-brand-cyan focus:ring-brand-cyan"><option value="1">Aman, bind dapat dipindahkan</option><option value=".8">Perlu verifikasi lebih lanjut</option><option value=".55">Berisiko / bind bermasalah</option></select></label>
                        <label class="text-sm text-brand-muted">Skin Epic<input x-model.number="account.epic" type="number" min="0" class="mt-1.5 w-full rounded-lg border-brand-surfacelight bg-brand-bg text-brand-text"></label>
                        <label class="text-sm text-brand-muted">Skin Collector<input x-model.number="account.collector" type="number" min="0" class="mt-1.5 w-full rounded-lg border-brand-surfacelight bg-brand-bg text-brand-text"></label>
                        <label class="text-sm text-brand-muted">Skin Legend<input x-model.number="account.legend" type="number" min="0" class="mt-1.5 w-full rounded-lg border-brand-surfacelight bg-brand-bg text-brand-text"></label>
                        <label class="text-sm text-brand-muted">Skin limited / kolaborasi<input x-model.number="account.limited" type="number" min="0" class="mt-1.5 w-full rounded-lg border-brand-surfacelight bg-brand-bg text-brand-text"></label>
                    </div>
                    <p class="mt-5 text-xs leading-relaxed text-brand-muted">Estimator memakai bobot koleksi, rank, dan keamanan akun. Kondisi bind, bukti kepemilikan, serta kelangkaan skin tetap harus diperiksa admin sebelum akun ditayangkan.</p>
                </div>
                <div class="rounded-xl border border-brand-cyan/35 bg-brand-cyan/10 p-5 sm:p-7">
                    <p class="text-sm text-brand-muted">Rentang harga estimasi</p>
                    <p class="mt-3 font-display text-2xl font-bold text-brand-text" x-text="formatRupiah(accountLow)"></p>
                    <p class="my-1 text-sm text-brand-muted">sampai</p>
                    <p class="font-display text-2xl font-bold text-brand-cyan" x-text="formatRupiah(accountHigh)"></p>
                    <p class="mt-5 text-xs leading-relaxed text-brand-muted">Bukan harga pasti atau jaminan laku. Gunakan sebagai titik awal saat memasang listing.</p>
                    <a href="{{ route('accounts.create') }}" class="mt-6 inline-flex rounded-lg bg-brand-cyan px-4 py-2.5 font-display font-semibold text-brand-bg">Jual Akun Saya →</a>
                </div>
            </section>
        </div>
    </div>

    <script>
        function mlCalculator() {
            return {
                tab: 'winrate',
                wr: { matches: 100, current: 55, target: 60 },
                wheel: { points: 0, stars: 0 },
                account: { rank: '140', security: '1', epic: 0, collector: 0, legend: 0, limited: 0 },
                get winsNeeded() {
                    const matches = Math.max(1, Number(this.wr.matches) || 1);
                    const currentWins = matches * Math.min(100, Math.max(0, Number(this.wr.current) || 0)) / 100;
                    const target = Math.min(100, Math.max(0, Number(this.wr.target) || 0)) / 100;
                    if (target <= currentWins / matches) return 0;
                    if (target >= 1) return null;
                    return Math.max(0, Math.ceil((target * matches - currentWins) / (1 - target)));
                },
                get winRateMessage() {
                    if (this.winsNeeded === null) return 'Target 100% tidak bisa dicapai bila akun sudah memiliki kekalahan.';
                    return this.winsNeeded === 0 ? 'Target sudah tercapai. Pertahankan performamu!' : `Menang ${this.winsNeeded} kali berturut-turut untuk mencapai target.`;
                },
                get wheelRemaining() { return Math.max(0, 200 - Number(this.wheel.points || 0)); },
                get wheelDiamonds() {
                    const effectivePoints = Math.max(0, this.wheelRemaining - (Number(this.wheel.stars || 0) / 20));
                    return Math.ceil(effectivePoints * 54 / 10) * 10;
                },
                get accountBase() {
                    const value = (Number(this.account.rank) || 0) + (Number(this.account.epic) || 0) * 30 + (Number(this.account.collector) || 0) * 90 + (Number(this.account.legend) || 0) * 300 + (Number(this.account.limited) || 0) * 80;
                    return Math.max(50, value) * 1000 * (Number(this.account.security) || 0.55);
                },
                get accountLow() { return Math.round(this.accountBase * .85 / 10000) * 10000; },
                get accountHigh() { return Math.round(this.accountBase * 1.2 / 10000) * 10000; },
                formatNumber(value) { return new Intl.NumberFormat('id-ID').format(value); },
                formatRupiah(value) { return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value); },
            };
        }
    </script>
</x-app-layout>
