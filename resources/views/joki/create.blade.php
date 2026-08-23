<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-semibold text-xl text-brand-text tracking-wide">Jasa Joki MLBB</h2>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            @if ($errors->any())
                <div class="max-w-3xl mx-auto bg-red-950/50 border border-red-800 text-red-300 px-4 py-3 rounded-lg mb-6 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div id="package-selection" class="max-w-5xl mx-auto {{ $errors->any() ? 'hidden' : '' }}">
                <div class="text-center mb-8">
                    <p class="font-mono text-xs tracking-[0.2em] text-brand-gold">PILIH LAYANAN</p>
                    <h1 class="font-display font-bold text-3xl sm:text-4xl text-brand-text mt-2">Pilih paket joki kamu</h1>
                    <p class="text-brand-muted mt-2">Pilih kategori layanan untuk melanjutkan ke formulir pemesanan.</p>
                </div>

                @if ($packages->isEmpty())
                    <div class="bg-brand-surface border border-brand-surfacelight rounded-xl p-10 text-center text-brand-muted">
                        Belum ada paket joki yang tersedia.
                    </div>
                @else
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach ($packages as $package)
                            @php $minPrice = $package->options->min('price'); @endphp
                            <button type="button" class="package-card group text-left bg-brand-surface border border-brand-surfacelight rounded-xl overflow-hidden hover:border-brand-gold hover:-translate-y-1 transition" data-package-id="{{ $package->id }}">
                                <div class="h-32 bg-gradient-to-br from-brand-gold/30 via-brand-surface to-brand-cyan/10 flex items-center justify-center relative overflow-hidden">
                                    @if ($package->image_path)
                                        <img src="{{ asset($package->image_path) }}" alt="{{ $package->name }}" class="absolute inset-0 h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                        <div class="absolute inset-0 bg-gradient-to-t from-brand-bg/50 to-transparent"></div>
                                    @endif
                                    <span class="text-5xl text-brand-gold/80">◆</span>
                                    <span class="absolute top-3 right-3 rounded-full bg-brand-bg/70 px-2 py-1 text-[10px] font-mono text-brand-gold">JOKI MLBB</span>
                                </div>
                                <div class="p-5">
                                    <p class="font-display font-semibold text-lg text-brand-text">{{ $package->name }}</p>
                                    @if ($package->star_range)
                                        <p class="text-sm text-brand-muted mt-1">{{ $package->star_range }}</p>
                                    @endif
                                    <div class="flex items-end justify-between mt-5">
                                        <span class="text-xs text-brand-muted">Mulai dari</span>
                                        <span class="font-display font-bold text-xl text-brand-gold">Rp{{ number_format($minPrice ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                    <span class="block mt-4 text-sm text-brand-cyan group-hover:translate-x-1 transition">Pilih paket →</span>
                                </div>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <form id="joki-form" action="{{ route('joki.store') }}" method="POST" class="max-w-3xl mx-auto space-y-5 {{ $errors->any() ? '' : 'hidden' }}">
                @csrf
                <input type="hidden" name="joki_package_option_id" id="joki_package_option_id" value="{{ old('joki_package_option_id') }}">

                <div class="flex items-center justify-between gap-3 bg-brand-surface border border-brand-gold/40 rounded-xl px-5 py-4">
                    <div>
                        <p class="text-xs text-brand-muted">Paket yang dipilih</p>
                        <p id="selected-package-name" class="font-display font-semibold text-brand-text">Pilih kategori joki</p>
                    </div>
                    <div class="text-right">
                        <p id="selected-package-price" class="font-display font-bold text-brand-gold">-</p>
                        <button type="button" id="change-package" class="text-xs text-brand-cyan hover:underline">Ganti paket</button>
                    </div>
                </div>

                <div class="bg-brand-surface rounded-xl border border-brand-surfacelight p-5 sm:p-6 space-y-5">
                    <div>
                        <p class="font-mono text-xs text-brand-cyan">LANGKAH 1</p>
                        <h2 class="font-display font-semibold text-xl text-brand-text mt-1">Masukkan Data Akun</h2>
                        <p class="text-sm text-brand-muted mt-1">Pastikan data yang kamu masukkan benar sebelum melanjutkan.</p>
                    </div>
                    <div class="rounded-lg border border-brand-cyan/30 bg-brand-cyan/10 p-3 text-sm text-brand-cyan">
                        Data login disimpan terenkripsi dan hanya digunakan tim joki selama pengerjaan. Ganti password setelah layanan selesai.
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="login_via" class="block text-sm text-brand-muted mb-1">Login Via</label>
                            <select id="login_via" name="login_via" required class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text focus:border-brand-cyan focus:ring-brand-cyan">
                                <option value="">Pilih login via</option>
                                @foreach (['Moonton Account', 'Facebook', 'Google', 'Temporary Account'] as $loginVia)
                                    <option value="{{ $loginVia }}" @selected(old('login_via') === $loginVia)>{{ $loginVia }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="user_id_nickname" class="block text-sm text-brand-muted mb-1">User ID & Nickname</label>
                            <input id="user_id_nickname" name="user_id_nickname" value="{{ old('user_id_nickname') }}" required placeholder="123456789 / Nama akun" class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text focus:border-brand-cyan focus:ring-brand-cyan">
                        </div>
                        <div>
                            <label for="email_phone_moonton_id" class="block text-sm text-brand-muted mb-1">Email / No. HP / Moonton ID</label>
                            <input id="email_phone_moonton_id" name="email_phone_moonton_id" value="{{ old('email_phone_moonton_id') }}" required placeholder="Email, nomor HP, atau Moonton ID" class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text focus:border-brand-cyan focus:ring-brand-cyan">
                        </div>
                        <div>
                            <label for="game_password" class="block text-sm text-brand-muted mb-1">Password</label>
                            <input id="game_password" type="password" name="game_password" required placeholder="Masukkan password akun" class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text focus:border-brand-cyan focus:ring-brand-cyan">
                        </div>
                        <div>
                            <label for="hero_request" class="block text-sm text-brand-muted mb-1">Request Hero <span class="text-xs">(opsional)</span></label>
                            <input id="hero_request" name="hero_request" value="{{ old('hero_request') }}" placeholder="Contoh: Fanny, Gusion" class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text focus:border-brand-cyan focus:ring-brand-cyan">
                        </div>
                        <div>
                            <label for="whatsapp_number" class="block text-sm text-brand-muted mb-1">Nomor WhatsApp</label>
                            <input id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number') }}" required placeholder="08xxxxxxxxxx" class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text focus:border-brand-cyan focus:ring-brand-cyan">
                        </div>
                    </div>
                    <div>
                        <label for="notes" class="block text-sm text-brand-muted mb-1">Catatan untuk Joki <span class="text-xs">(opsional)</span></label>
                        <textarea id="notes" name="notes" rows="3" placeholder="Contoh: main malam saja, jangan ubah emblem" class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text focus:border-brand-cyan focus:ring-brand-cyan">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="bg-brand-surface rounded-xl border border-brand-surfacelight p-5 sm:p-6">
                    <div class="mb-4">
                        <p class="font-mono text-xs text-brand-cyan">LANGKAH 2</p>
                        <h2 class="font-display font-semibold text-xl text-brand-text mt-1">Pilih Nominal</h2>
                    </div>
                    <div id="options-list" class="space-y-5"></div>
                    <p id="options-empty" class="hidden text-sm text-brand-muted text-center py-4">Tidak ada pilihan nominal untuk kategori ini.</p>
                </div>

                <div class="flex items-start gap-3 rounded-lg border border-brand-surfacelight bg-brand-surface p-4 text-sm text-brand-muted">
                    <input id="terms" type="checkbox" required class="mt-0.5 rounded border-brand-surfacelight bg-brand-bg text-brand-cyan focus:ring-brand-cyan">
                    <label for="terms">Saya memastikan data akun benar dan menyetujui pengerjaan joki sesuai informasi layanan.</label>
                </div>
                <button type="submit" class="w-full bg-brand-gold text-brand-bg font-display font-semibold text-lg py-3.5 rounded-lg hover:opacity-90 transition">Lanjut ke Pembayaran</button>
            </form>
        </div>
    </div>

    <div id="info-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 p-4" role="dialog" aria-modal="true" aria-labelledby="info-title">
        <div class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-xl border border-brand-surfacelight bg-brand-bg shadow-2xl">
            <div class="flex items-start justify-between gap-4 border-b border-brand-surfacelight p-5">
                <div>
                    <p class="font-mono text-xs text-brand-gold">INFORMASI LAYANAN</p>
                    <h2 id="info-title" class="font-display font-semibold text-xl text-brand-text mt-1">Sebelum memesan jasa joki</h2>
                </div>
                <button type="button" id="close-info" class="text-brand-muted hover:text-brand-text text-2xl leading-none">×</button>
            </div>
            <div class="p-5 text-sm text-brand-muted space-y-4">
                <p class="text-brand-gold font-semibold">Mohon luangkan waktu untuk membaca informasi sebelum melakukan pemesanan.</p>
                <ol class="list-decimal list-inside space-y-2">
                    <li>Pastikan data akun yang diberikan benar dan aktif.</li>
                    <li>Pengerjaan mengikuti antrean dan jam operasional tim joki.</li>
                    <li>Jangan login ke akun selama proses pengerjaan berlangsung.</li>
                    <li>Jangan mengubah password atau mengeluarkan perangkat tim sebelum pesanan selesai.</li>
                    <li>Estimasi waktu dapat berubah sesuai kondisi server, rank, dan target paket.</li>
                    <li>Setelah selesai, segera ganti password akun untuk keamanan.</li>
                    <li>Keluhan terkait pesanan wajib disertai nomor invoice.</li>
                </ol>
                <div class="rounded-lg bg-brand-cyan/10 border border-brand-cyan/30 p-3 text-brand-cyan">Data login dienkripsi dan hanya dapat diakses oleh tim yang menangani pesanan.</div>
            </div>
            <div class="flex gap-3 border-t border-brand-surfacelight p-5">
                <button type="button" id="cancel-info" class="flex-1 rounded-lg border border-brand-surfacelight py-3 text-sm text-brand-text hover:border-brand-muted">Kembali</button>
                <button type="button" id="accept-info" class="flex-1 rounded-lg bg-brand-gold py-3 text-sm font-semibold text-brand-bg hover:opacity-90">Saya Mengerti, Lanjut</button>
            </div>
        </div>
    </div>

    <script>
        // Menggunakan variabel $packagesForJs dari Controller
        const packagesData = @json($packagesForJs ?? []);

        const packageSelection = document.getElementById('package-selection');
        const jokiForm = document.getElementById('joki-form');
        const infoModal = document.getElementById('info-modal');
        const optionsList = document.getElementById('options-list');
        const optionsEmpty = document.getElementById('options-empty');
        const optionInput = document.getElementById('joki_package_option_id');
        const selectedName = document.getElementById('selected-package-name');
        const selectedPrice = document.getElementById('selected-package-price');
        let chosenPackage = null;
        let chosenOption = null;

        function escapeHtml(value) {
            const element = document.createElement('span');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        function renderOptions(pkg) {
            chosenPackage = pkg;
            optionsList.innerHTML = '';

            if (!pkg.options || pkg.options.length === 0) {
                optionsEmpty.classList.remove('hidden');
            } else {
                optionsEmpty.classList.add('hidden');
                const optionGroups = pkg.options.reduce((groups, option) => {
                    const label = option.group_label || pkg.star_range || 'Pilihan Nominal';
                    (groups[label] ??= []).push(option);
                    return groups;
                }, {});

                Object.entries(optionGroups).forEach(([groupLabel, options]) => {
                    const group = document.createElement('section');
                    group.className = 'rounded-xl border border-brand-surfacelight bg-brand-bg/30 p-4 sm:p-5';
                    group.innerHTML = `<h3 class="mb-4 border-b border-brand-surfacelight pb-3 text-sm font-semibold text-brand-text">${escapeHtml(groupLabel)}</h3>`;
                    const grid = document.createElement('div');
                    grid.className = 'grid sm:grid-cols-2 lg:grid-cols-3 gap-4';

                    options.forEach(opt => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.dataset.optionId = opt.id;
                        btn.className = 'option-card group overflow-hidden rounded-xl border border-brand-surfacelight bg-brand-bg text-left transition hover:border-brand-gold';
                        const originalPrice = opt.original_price_formatted
                            ? `<span class="block mt-1 text-xs text-pink-400 line-through">${escapeHtml(opt.original_price_formatted)}</span>`
                            : '';
                        const discount = opt.discount_label
                            ? `<span class="rounded bg-brand-gold px-1.5 py-0.5 text-[10px] font-semibold text-brand-bg">${escapeHtml(opt.discount_label)}</span>`
                            : '';
                        btn.innerHTML = `
                            <div class="min-h-24 bg-[#5d576d] px-4 py-3">
                                <span class="block text-sm font-semibold text-brand-text">${escapeHtml(opt.label)}</span>
                                <span class="block mt-1 font-display font-bold text-lg text-brand-gold">${escapeHtml(opt.price_formatted)}</span>
                                ${originalPrice}
                            </div>
                            <div class="flex min-h-9 items-center justify-end gap-2 border-t border-brand-surfacelight bg-gradient-to-r from-[#6a6380] to-[#827b98] px-3 py-1.5">
                                ${discount}
                                <span class="rounded bg-white px-2 py-0.5 text-[9px] font-semibold text-[#356b5c]">✦ MANUAL</span>
                            </div>`;
                        btn.addEventListener('click', () => selectOption(opt));
                        grid.appendChild(btn);
                    });

                    group.appendChild(grid);
                    optionsList.appendChild(group);
                });
            }
        }

        function selectOption(opt) {
            chosenOption = opt;
            optionInput.value = opt.id;
            selectedName.textContent = `${chosenPackage.name} - ${opt.label}`;
            selectedPrice.textContent = opt.price_formatted;
            document.querySelectorAll('.option-card').forEach(card => {
                const selected = card.dataset.optionId == opt.id;
                card.classList.toggle('border-brand-gold', selected);
                card.classList.toggle('ring-1', selected);
                card.classList.toggle('ring-brand-gold', selected);
            });
        }

        function closeInfo() {
            infoModal.classList.add('hidden');
            infoModal.classList.remove('flex');
        }

        document.querySelectorAll('.package-card').forEach(card => {
            card.addEventListener('click', () => {
                const pkg = packagesData.find(p => p.id == card.dataset.packageId);
                if (pkg) {
                    chosenOption = null;
                    optionInput.value = '';
                    selectedName.textContent = pkg.name;
                    selectedPrice.textContent = '-';
                    renderOptions(pkg);
                    packageSelection.classList.add('hidden');
                    jokiForm.classList.remove('hidden');
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            });
        });

        document.getElementById('close-info').addEventListener('click', closeInfo);
        document.getElementById('cancel-info').addEventListener('click', closeInfo);

        let infoAccepted = false;
        jokiForm.addEventListener('submit', (event) => {
            if (!optionInput.value) {
                event.preventDefault();
                optionsList.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }

            if (!infoAccepted) {
                event.preventDefault();
                infoModal.classList.remove('hidden');
                infoModal.classList.add('flex');
            }
        });

        document.getElementById('accept-info').addEventListener('click', () => {
            infoAccepted = true;
            closeInfo();
            jokiForm.requestSubmit();
        });

        document.getElementById('change-package').addEventListener('click', () => {
            jokiForm.classList.add('hidden');
            packageSelection.classList.remove('hidden');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        const oldOptionId = optionInput.value;
        if (oldOptionId) {
            const packageWithOldOption = packagesData.find(pkg => pkg.options.some(opt => opt.id == oldOptionId));
            if (packageWithOldOption) {
                renderOptions(packageWithOldOption);
                selectOption(packageWithOldOption.options.find(opt => opt.id == oldOptionId));
            }
        }
    </script>
</x-app-layout>
