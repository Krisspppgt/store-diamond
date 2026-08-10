<x-guest-layout>
    <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center max-w-5xl mx-auto">

        {{-- Branding side --}}
        <div class="hidden lg:block">
            <p class="font-mono text-xs tracking-[0.3em] text-brand-gold mb-4">GABUNG SEKARANG</p>
            <h1 class="font-display font-bold text-4xl xl:text-5xl text-brand-text leading-tight">
                Buat akun,<br>
                <span class="text-brand-gold">main lebih mudah.</span>
            </h1>
            <p class="mt-5 text-brand-muted text-lg max-w-md leading-relaxed">
                Daftar gratis untuk akses jasa joki, pasang akun jual, dan lacak semua pesananmu di satu tempat.
            </p>
            <ul class="mt-8 space-y-3 text-sm text-brand-muted">
                <li class="flex items-start gap-3">
                    <span class="text-brand-cyan mt-0.5">✓</span>
                    <span>Pesanan joki & jual akun tersimpan aman</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="text-brand-cyan mt-0.5">✓</span>
                    <span>Data login akun dienkripsi AES-256</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="text-brand-cyan mt-0.5">✓</span>
                    <span>Notifikasi status via WhatsApp</span>
                </li>
            </ul>
        </div>

        {{-- Form card --}}
        <div class="w-full max-w-md mx-auto lg:max-w-none">
            <div class="bg-brand-surface border border-brand-surfacelight rounded-xl p-6 sm:p-8"
                 style="clip-path: polygon(0 0, 100% 0, 100% 96%, 96% 100%, 0 100%)">

                <div class="lg:hidden mb-6">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 mb-4">
                        <svg width="24" height="24" viewBox="0 0 32 32" fill="none">
                            <path d="M16 2L28 12L16 30L4 12L16 2Z" fill="#00D9FF" fill-opacity="0.9"/>
                            <path d="M16 2L28 12H4L16 2Z" fill="#FFB800"/>
                            <path d="M4 12H28L16 30L4 12Z" fill="#00D9FF"/>
                        </svg>
                        <span class="font-display font-bold text-lg text-brand-text">KRISS<span class="text-brand-gold">STORE</span></span>
                    </a>
                    <h2 class="font-display font-semibold text-2xl text-brand-text">Daftar</h2>
                    <p class="text-brand-muted text-sm mt-1">Buat akun KrissStore baru</p>
                </div>

                <div class="hidden lg:block mb-6">
                    <h2 class="font-display font-semibold text-2xl text-brand-text">Daftar</h2>
                    <p class="text-brand-muted text-sm mt-1">Isi data di bawah untuk membuat akun</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm text-brand-muted mb-1.5">Nama Lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                            class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text placeholder-brand-muted/50 focus:border-brand-cyan focus:ring-brand-cyan"
                            placeholder="Nama kamu">
                        <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-400" />
                    </div>

                    <div>
                        <label for="email" class="block text-sm text-brand-muted mb-1.5">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                            class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text placeholder-brand-muted/50 focus:border-brand-cyan focus:ring-brand-cyan"
                            placeholder="nama@email.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
                    </div>

                    <div>
                        <label for="password" class="block text-sm text-brand-muted mb-1.5">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password"
                            class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text placeholder-brand-muted/50 focus:border-brand-cyan focus:ring-brand-cyan"
                            placeholder="Minimal 8 karakter">
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm text-brand-muted mb-1.5">Konfirmasi Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                            class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text placeholder-brand-muted/50 focus:border-brand-cyan focus:ring-brand-cyan"
                            placeholder="Ulangi password">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-400" />
                    </div>

                    <button type="submit"
                        class="w-full bg-brand-cyan text-brand-bg font-display font-semibold text-lg py-3 rounded-lg hover:opacity-90 transition mt-2">
                        Buat Akun
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-brand-muted">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-brand-cyan font-medium hover:opacity-80 transition">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>
