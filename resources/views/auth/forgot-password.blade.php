<x-guest-layout>
    <x-auth-card
        title="Lupa Password"
        subtitle="Masukkan email akunmu, kami akan kirim link reset password.">

        <x-auth-session-status class="mb-4 text-sm text-brand-cyan" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm text-brand-muted mb-1.5">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full rounded-lg bg-brand-bg border-brand-surfacelight text-brand-text placeholder-brand-muted/50 focus:border-brand-cyan focus:ring-brand-cyan"
                    placeholder="nama@email.com">
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
            </div>

            <button type="submit"
                class="w-full bg-brand-cyan text-brand-bg font-display font-semibold text-lg py-3 rounded-lg hover:opacity-90 transition">
                Kirim Link Reset
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-brand-muted">
            Ingat password-mu?
            <a href="{{ route('login') }}" class="text-brand-cyan font-medium hover:opacity-80 transition">Kembali masuk</a>
        </p>
    </x-auth-card>
</x-guest-layout>
