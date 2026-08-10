<x-guest-layout>
    <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center max-w-5xl mx-auto">

        {{-- Branding side --}}
        <div class="hidden lg:block">
            <p class="font-mono text-xs tracking-[0.3em] text-brand-gold mb-4">KRISSSTORE</p>
            <h1 class="font-display font-bold text-4xl xl:text-5xl text-brand-text leading-tight">
                Selamat datang<br>
                <span class="text-brand-cyan">kembali.</span>
            </h1>
            <p class="mt-5 text-brand-muted text-lg max-w-md leading-relaxed">
                Masuk untuk pesan joki, pasang akun jual, dan kelola riwayat transaksimu.
            </p>
            <div class="mt-8 flex flex-wrap gap-4 text-sm">
                <span class="inline-flex items-center gap-2 text-brand-muted">
                    <span class="text-brand-cyan">◆</span> Top up diamond
                </span>
                <span class="inline-flex items-center gap-2 text-brand-muted">
                    <span class="text-brand-gold">◆</span> Jasa joki rank
                </span>
                <span class="inline-flex items-center gap-2 text-brand-muted">
                    <span class="text-brand-cyan">◆</span> Jual akun MLBB
                </span>
            </div>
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
                    <h2 class="font-display font-semibold text-2xl text-brand-text">Masuk</h2>
                    <p class="text-brand-muted text-sm mt-1">Akses akun KrissStore-mu</p>
                </div>

                <div class="hidden lg:block mb-6">
                    <h2 class="font-display font-semibold text-2xl text-brand-text">Masuk</h2>
                    <p class="text-brand-muted text-sm mt-1">Masukkan email dan password-mu</p>
                </div>

                <x-auth-session-status class="mb-4 text-sm text-brand-cyan" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm text-brand-muted mb-1.5">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                            class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text placeholder-brand-muted/50 focus:border-brand-cyan focus:ring-brand-cyan"
                            placeholder="nama@email.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
                    </div>

                    <div>
                        <label for="password" class="block text-sm text-brand-muted mb-1.5">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text placeholder-brand-muted/50 focus:border-brand-cyan focus:ring-brand-cyan"
                            placeholder="••••••••">
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
                    </div>

                    <div class="flex items-center justify-between">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox" name="remember"
                                class="rounded border-brand-surfacelight bg-brand-bg text-brand-cyan focus:ring-brand-cyan focus:ring-offset-brand-surface">
                            <span class="ms-2 text-sm text-brand-muted">Ingat saya</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm text-brand-cyan hover:opacity-80 transition">
                                Lupa password?
                            </a>
                        @endif
                    </div>

                    <button type="submit"
                        class="w-full bg-brand-cyan text-brand-bg font-display font-semibold text-lg py-3 rounded-lg hover:opacity-90 transition">
                        Masuk
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-brand-muted">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-brand-cyan font-medium hover:opacity-80 transition">Daftar sekarang</a>
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>
