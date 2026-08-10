<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KrissStore — Top Up Diamond, Jasa Joki & Jual Akun MLBB</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=rajdhani:500,600,700|plus-jakarta-sans:400,500,600,700|jetbrains-mono:400,500" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-brand-bg font-sans antialiased">

    @include('layouts.navigation')

    {{-- HERO --}}
    <section class="relative overflow-hidden">
        {{-- Faceted diamond backdrop --}}
        <div class="absolute -right-24 top-0 opacity-80 pointer-events-none select-none">
            <svg width="620" height="620" viewBox="0 0 620 620" fill="none">
                <polygon points="310,40 460,180 310,320 160,180" fill="#131B2E"/>
                <polygon points="160,180 310,320 310,40" fill="#00D9FF" fill-opacity="0.18"/>
                <polygon points="460,180 310,320 310,40" fill="#FFB800" fill-opacity="0.14"/>
                <polygon points="310,320 460,180 560,300 310,560 60,300 160,180" fill="#131B2E" stroke="#1B2540" stroke-width="1"/>
                <polygon points="310,320 560,300 310,560" fill="#00D9FF" fill-opacity="0.10"/>
                <polygon points="310,320 60,300 310,560" fill="#FFB800" fill-opacity="0.08"/>
                <polygon points="160,180 310,320 60,300" fill="#00D9FF" fill-opacity="0.05"/>
                <polygon points="460,180 310,320 560,300" fill="#FFB800" fill-opacity="0.05"/>
            </svg>
        </div>

        <div class="relative max-w-7xl mx-auto px-6 lg:px-8 pt-20 pb-28">
            <p class="font-mono text-xs tracking-[0.3em] text-brand-gold mb-5">
                TOP UP · JASA JOKI · JUAL AKUN
            </p>
            <h1 class="font-display font-bold text-5xl sm:text-6xl lg:text-7xl text-brand-text leading-[1.05] max-w-3xl">
                Diamond masuk.<br>
                Rank naik.<br>
                <span class="text-brand-cyan">Tanpa drama.</span>
            </h1>
            <p class="mt-6 text-brand-muted text-lg max-w-xl">
                Top up Diamond Mobile Legends via QRIS, langsung diproses otomatis.
                Butuh bantuan push rank? Tim joki terpercaya siap bantu, data akunmu terenkripsi aman.
            </p>

            <div class="mt-9 flex flex-wrap gap-4">
                <a href="{{ route('topup.create') }}"
                   class="bg-brand-cyan text-brand-bg font-display font-semibold text-lg px-7 py-3.5 rounded-lg hover:opacity-90 transition"
                   style="clip-path: polygon(0 0, 100% 0, 100% 70%, 92% 100%, 0 100%)">
                    Top Up Sekarang
                </a>
                <a href="{{ route('order.tracking.form') }}"
                   class="border border-brand-surfacelight text-brand-text font-display font-semibold text-lg px-7 py-3.5 rounded-lg hover:border-brand-cyan transition">
                    Lacak Pesanan
                </a>
            </div>
        </div>
    </section>

    {{-- LAYANAN --}}
    <section class="relative max-w-7xl mx-auto px-6 lg:px-8 pb-24">
        <div class="grid md:grid-cols-3 gap-5">

            {{-- Top Up --}}
            <a href="{{ route('topup.create') }}" class="group block bg-brand-surface p-7 pb-9 hover:bg-brand-surfacelight transition"
               style="clip-path: polygon(0 0, 100% 0, 100% 88%, 88% 100%, 0 100%)">
                <div class="w-11 h-11 flex items-center justify-center mb-5" style="background:#00D9FF1a; clip-path: polygon(50% 0, 100% 25%, 100% 75%, 50% 100%, 0 75%, 0 25%)">
                    <span class="text-brand-cyan text-xl">◆</span>
                </div>
                <h3 class="font-display font-semibold text-xl text-brand-text mb-2">Top Up Diamond</h3>
                <p class="text-brand-muted text-sm leading-relaxed">
                    Pilih nominal, masukkan User ID & Zone ID, bayar QRIS. Diamond otomatis masuk begitu pembayaran terverifikasi.
                </p>
                <span class="inline-block mt-4 text-brand-cyan text-sm font-medium group-hover:translate-x-1 transition">Top up →</span>
            </a>

            {{-- Joki --}}
            <a href="{{ route('joki.create') }}" class="group block bg-brand-surface p-7 pb-9 hover:bg-brand-surfacelight transition"
               style="clip-path: polygon(0 0, 100% 0, 100% 88%, 88% 100%, 0 100%)">
                <div class="w-11 h-11 flex items-center justify-center mb-5" style="background:#FFB8001a; clip-path: polygon(50% 0, 100% 25%, 100% 75%, 50% 100%, 0 75%, 0 25%)">
                    <span class="text-brand-gold text-xl">◆</span>
                </div>
                <h3 class="font-display font-semibold text-xl text-brand-text mb-2">Jasa Joki</h3>
                <p class="text-brand-muted text-sm leading-relaxed">
                    Push rank dari Epic sampai Mythic. Data login akunmu dienkripsi, hanya bisa diakses untuk pengerjaan.
                </p>
                <span class="inline-block mt-4 text-brand-gold text-sm font-medium group-hover:translate-x-1 transition">Pesan joki →</span>
            </a>

            {{-- Jual Akun --}}
            <a href="{{ route('accounts.index') }}" class="group block bg-brand-surface p-7 pb-9 hover:bg-brand-surfacelight transition"
               style="clip-path: polygon(0 0, 100% 0, 100% 88%, 88% 100%, 0 100%)">
                <div class="w-11 h-11 flex items-center justify-center mb-5" style="background:#00D9FF1a; clip-path: polygon(50% 0, 100% 25%, 100% 75%, 50% 100%, 0 75%, 0 25%)">
                    <span class="text-brand-cyan text-xl">◆</span>
                </div>
                <h3 class="font-display font-semibold text-xl text-brand-text mb-2">Jual Akun</h3>
                <p class="text-brand-muted text-sm leading-relaxed">
                    Pasang akun lamamu, tim kami verifikasi, lalu tayang di katalog. Pembeli chat langsung ke WhatsApp-mu.
                </p>
                <span class="inline-block mt-4 text-brand-cyan text-sm font-medium group-hover:translate-x-1 transition">Lihat katalog →</span>
            </a>

        </div>
    </section>

    {{-- KENAPA KRISSSTORE --}}
    <section class="border-t border-brand-surfacelight">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-16">
            <div class="grid sm:grid-cols-3 gap-10">
                <div>
                    <p class="font-mono text-brand-cyan text-sm mb-2">QRIS</p>
                    <p class="text-brand-text font-medium mb-1">Pembayaran dinamis</p>
                    <p class="text-brand-muted text-sm">Scan sekali, kode QRIS otomatis dibuat khusus untuk pesananmu.</p>
                </div>
                <div>
                    <p class="font-mono text-brand-gold text-sm mb-2">AES-256</p>
                    <p class="text-brand-text font-medium mb-1">Data terenkripsi</p>
                    <p class="text-brand-muted text-sm">Login akun untuk joki & jual-beli disimpan dalam bentuk terenkripsi.</p>
                </div>
                <div>
                    <p class="font-mono text-brand-cyan text-sm mb-2">REAL-TIME</p>
                    <p class="text-brand-text font-medium mb-1">Lacak kapan saja</p>
                    <p class="text-brand-muted text-sm">Cek status pesanan langsung pakai nomor invoice, tanpa perlu login.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="border-t border-brand-surfacelight py-8">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 text-brand-muted text-sm">
            © {{ date('Y') }} KrissStore. Bukan situs resmi Moonton/Mobile Legends: Bang Bang.
        </div>
    </footer>

</body>
</html>